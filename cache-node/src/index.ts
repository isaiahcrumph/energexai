import 'dotenv/config';
import express, { Request, Response } from 'express';
import cors from 'cors';
import { env } from './env';
import { getAllPosts, getPost } from './mysql';
import { redis, safeGet, safeSetEx } from './redis';

const app = express();
app.use(cors());
app.use(express.json());

app.get('/health', (_req: Request, res: Response) => res.json({ ok: true }));

app.get('/cache/posts', async (_req: Request, res: Response) => {
  const key = 'posts:all';
  const cached = await safeGet(key);
  if (cached) return res.type('application/json').send(cached);

  const rows = await getAllPosts();
  await safeSetEx(key, 60, JSON.stringify(rows));
  res.json(rows);
});

app.get('/cache/posts/:id', async (req: Request, res: Response) => {
  const id = Number(req.params.id);
  if (!Number.isFinite(id)) return res.status(400).json({ message: 'Invalid id' });

  const key = `posts:${id}`;
  const cached = await safeGet(key);
  if (cached) return res.type('application/json').send(cached);

  const row = await getPost(id);
  if (!row) return res.status(404).json({ message: 'Not found' });

  await safeSetEx(key, 60, JSON.stringify(row));
  res.json(row);
});

const server = app.listen(env.PORT,  () => {
  console.log(`Cache service listening on :${env.PORT}`);
});

async function shutdown() {
  server.close(() => {});
  try { await redis.quit(); } catch {}
  process.exit(0);
}
process.on('SIGINT', shutdown);
process.on('SIGTERM', shutdown);

export default app;

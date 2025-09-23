import mysql from 'mysql2/promise';
import { env } from './env';

export const pool = mysql.createPool({
  host: env.MYSQL_HOST,
  port: env.MYSQL_PORT,
  user: env.MYSQL_USER,
  password: env.MYSQL_PASSWORD,
  database: env.MYSQL_DATABASE,
  connectionLimit: 5
});

export type Post = { id: number; title: string; content: string; user_id: number; created_at: string };

export async function getAllPosts(): Promise<Post[]> {
  const [rows] = await pool.query('SELECT id, title, content, user_id, created_at FROM posts ORDER BY id DESC');
  return rows as Post[];
}

export async function getPost(id: number): Promise<Post | null> {
  const [rows] = await pool.query('SELECT id, title, content, user_id, created_at FROM posts WHERE id = ?', [id]);
  const r = rows as Post[];
  return r[0] ?? null;
}

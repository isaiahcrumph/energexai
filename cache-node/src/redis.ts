import Redis from 'ioredis';
import { env } from './env';

export const redis = new Redis(env.REDIS_PORT, env.REDIS_HOST, {
  lazyConnect: true,
  enableOfflineQueue: true
});

export async function safeGet(key: string): Promise<string | null> {
  try { return await redis.get(key); } catch { return null; }
}
export async function safeSetEx(key: string, ttlSec: number, value: string): Promise<void> {
  try { await redis.setex(key, ttlSec, value); } catch {}
}

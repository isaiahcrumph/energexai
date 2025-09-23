import request from 'supertest';

// We will mock both redis and mysql layer:
jest.unstable_mockModule('../src/redis', () => {
  const store = new Map<string, string>();
  return {
    redis: { quit: async () => {} },
    safeGet: async (k: string) => store.get(k) ?? null,
    safeSetEx: async (k: string, _ttl: number, v: string) => { store.set(k, v); }
  };
});

jest.unstable_mockModule('../src/mysql', () => {
  return {
    getAllPosts: async () => [{ id: 1, title: 'Hello', content: 'World', user_id: 1, created_at: '2025-01-01 00:00:00' }],
    getPost: async (id: number) => id === 1 ? { id: 1, title: 'Hello', content: 'World', user_id: 1, created_at: '2025-01-01 00:00:00' } : null
  };
});

describe('cache endpoints', () => {
  let app: any;
  beforeAll(async () => {
    const m = await import('../src/index');
    app = (m as any).default;
  });

  it('GET /cache/posts returns an array', async () => {
    const res = await request(app).get('/cache/posts');
    expect(res.status).toBe(200);
    expect(Array.isArray(res.body)).toBe(true);
  });

  it('GET /cache/posts/1 returns a post', async () => {
    const res = await request(app).get('/cache/posts/1');
    expect(res.status).toBe(200);
    expect(res.body).toHaveProperty('id', 1);
  });

  it('GET /cache/posts/999 returns 404', async () => {
    const res = await request(app).get('/cache/posts/999');
    expect(res.status).toBe(404);
  });
});


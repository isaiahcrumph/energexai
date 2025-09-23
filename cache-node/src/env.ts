import { z } from 'zod';

const Schema = z.object({
  PORT: z.string().default('4000'),
  REDIS_HOST: z.string(),
  REDIS_PORT: z.coerce.number(),
  MYSQL_HOST: z.string(),
  MYSQL_PORT: z.coerce.number(),
  MYSQL_DATABASE: z.string(),
  MYSQL_USER: z.string(),
  MYSQL_PASSWORD: z.string()
});

export const env = Schema.parse(process.env);

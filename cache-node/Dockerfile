FROM node:20-alpine

WORKDIR /app

# Copy only package files first for layer caching
COPY package.json package-lock.json* ./
RUN npm ci || npm i

# Copy source & config
COPY tsconfig.json jest.config.cjs ./
COPY src ./src
COPY tests ./tests

ENV NODE_ENV=production
RUN npm run build && npm prune --production

EXPOSE 4000
CMD ["node", "dist/index.js"]

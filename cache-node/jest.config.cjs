module.exports = {
    testEnvironment: 'node',
    extensionsToTreatAsEsm: ['.ts'],
    transform: {
      '^.+\\.tsx?$': ['ts-jest', { tsconfig: 'tsconfig.json', useESM: true }]
    },
    testMatch: ['**/tests/**/*.test.ts'],
    moduleNameMapper: { '^#/(.*)$': '<rootDir>/src/$1' }
  };
  
// Minimal typing to satisfy TypeScript when using ESM mock helper
declare namespace jest {
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    function unstable_mockModule(moduleName: string, factory: () => any, options?: any): Promise<void> | void;
  }
  
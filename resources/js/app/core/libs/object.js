// Filter.js

export default class Filter {
    constructor(item) {
      if (typeof item !== "object" || item === null) {
        throw new TypeError("Filter expects an object");
      }
      this.item = item;
    }
  
    // Select only the given keys
    select(keys) {
      if (!Array.isArray(keys)) {
        throw new TypeError("select() expects an array of keys");
      }
  
      this.item = Object.fromEntries(
        Object.entries(this.item).filter(([key]) => keys.includes(key))
      );
  
      return this; // enable chaining
    }
  
    // Omit specific keys
    omit(keys) {
      if (!Array.isArray(keys)) {
        throw new TypeError("omit() expects an array of keys");
      }
  
      this.item = Object.fromEntries(
        Object.entries(this.item).filter(([key]) => !keys.includes(key))
      );
  
      return this; // enable chaining
    }
  
    // Return final result
    result() {
      return this.item;
    }
  }
  
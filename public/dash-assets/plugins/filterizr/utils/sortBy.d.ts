/**
 * Simple non-mutating sorting function for arrays of objects by a Property
 * @param {Array} array to sort
 * @param {Function} propFn fetches the Property by which to sort
 * @return {Array} a new sorted array
 */
export declare const sortBy: (array: any[], propFn: Function) => any[];

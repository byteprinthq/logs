declare module 'virtual:words' {
    const words: Record<string, () => Promise<unknown>>;
    export default words;
}
declare module 'virtual:signs' {
    const signs: import('./watch').Signs;
    export default signs;
}

// What the console page needs of data/rules.json: how to tell that a line may be a fault. The words for people stay on the server.
import { readFileSync } from 'node:fs';

export const pick = () => {
    const { starts, said, rules } = JSON.parse(readFileSync('data/rules.json', 'utf8'));
    return { starts, said, rules: rules.filter((rule) => rule.level !== 'hint').map(({ id, has, match }) => [id, has, match]) };
};

export function signs() {
    const name = 'virtual:signs';
    return {
        name: 'signs',
        resolveId: (id) => (id === name ? `\0${name}` : null),
        load(id) {
            if (id !== `\0${name}`) return null;
            this.addWatchFile(`${process.cwd()}/data/rules.json`);
            return `export default JSON.parse(${JSON.stringify(JSON.stringify(pick()))});`;
        },
    };
}

import './styles.css';
import { definePterodactylExtension, useCurrentServer } from '@pterodactyl/sdk';
import Hint from './Hint';
import { useOpen } from './plans';
import { named } from './named';

/** Not on the console where the extension is closed for the server. */
function OnConsole() {
    return useOpen('logs', useCurrentServer()) ? <Hint /> : null;
}

export default definePterodactylExtension({
    setup({ screens, slots }) {
        screens.register('main', named(() => import('./Page')), { visible: ({ server }) => useOpen('logs', server) });
        screens.register('owner', named(() => import('./Owner')));
        slots.register('server.console.before', OnConsole);
    },
});

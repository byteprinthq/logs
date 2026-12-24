import { Alert, PanelLink, useCurrentServer, useServerPermission, useServerResources } from '@pterodactyl/sdk';
import { useCheck, type Finding } from './api';
import { useWords } from './words';

/** On the console of a server that is off: the reason, when a rule knows it. */
export default function Hint() {
    const server = useCurrentServer();
    const lists = useServerPermission('file.read');
    const reads = useServerPermission('file.read-content');
    if (!server || !lists || !reads) return null;
    return <Reason uuid={server.attributes.uuid} identifier={server.attributes.identifier} />;
}

function Reason({ uuid, identifier }: { uuid: string; identifier: string }) {
    const { data: state } = useServerResources(uuid, (one) => one.attributes.current_state);
    const { data } = useCheck(uuid, null, state === 'offline', true);
    const one = state === 'offline' ? data?.found.find((found) => found.level === 'stop') : undefined;
    // The words are asked for when there is something to say, not on every page.
    return one ? <Said one={one} identifier={identifier} /> : null;
}

function Said({ one, identifier }: { one: Finding; identifier: string }) {
    const { t, ready } = useWords();
    if (!ready) return null;
    return (
        <Alert type='danger' className='logsx-hint logsx-rise' title={one.title}>
            <p>{one.do}</p>
            <PanelLink className='logsx-hint-link' destination={{ extension: 'logs', screen: 'main', params: { id: identifier }, search: { file: one.path, at: one.at } }}>
                {t('to_logs')}
            </PanelLink>
        </Alert>
    );
}

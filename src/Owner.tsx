import { Button, Card, http, PageContentBlock, PageHeading, Spinner, toast } from '@pterodactyl/sdk';
import { useQuery } from '@tanstack/react-query';
import { useState } from 'react';
import { type Open, seen, why } from './api';
import { when } from './when';
import { useWords } from './words';

const HERE = '/api/admin/extensions/logs';

/** For administrators: what is over here, but still lies at mclo.gs, and why. */
export default function Owner() {
    const { t, locale, ready } = useWords();
    const { data, error, isPending, refetch } = useQuery({ queryKey: ['logs', 'open'], queryFn: async () => (await http.get<{ count: number; open: Open[] }>(HERE)).data, retry: false });
    const [busy, setBusy] = useState<number | null>(null);
    const retry = async (one: Open) => {
        setBusy(one.id);
        try {
            await http.post(`${HERE}/${one.id}`, {}, { timeout: 40_000 });
            toast.success(t('withdrawn_outside'));
        } catch (problem) {
            toast.error(why(problem));
        } finally {
            await refetch();
            setBusy(null);
        }
    };
    return (
        <PageContentBlock title={ready ? t('admin_title') : 'Logs'}>
            {!ready || isPending ? (
                <div className='logsx-wait'>
                    <Spinner />
                </div>
            ) : (
                <div className='logsx-links logsx-owner' dir={locale.startsWith('ar') ? 'rtl' : 'ltr'}>
                    <PageHeading title={t('admin_title')} description={t('admin_about')} />
                    <Card>
                        {error ? (
                            <p role='alert'>{why(error)}</p>
                        ) : !data.open.length ? (
                            <p className='logsx-quiet'>{t('admin_none')}</p>
                        ) : (
                            <ul>
                                {data.open.map((one) => (
                                    <li key={one.id}>
                                        <div>
                                            <a href={one.link} target='_blank' rel='noreferrer noopener'>
                                                <bdi>{seen(one.path)}</bdi>
                                            </a>
                                            <span className='logsx-quiet'>
                                                {one.server && <><bdi>{one.server}</bdi>. </>}
                                                {one.reason && t(`reason_${one.reason}`)} {t('ended_when', { when: when(one.since, locale) })} {one.by && t('shared_by', { name: one.by })}
                                            </span>
                                            <span className='logsx-quiet'>
                                                {one.tried ? t('last_try', { when: when(one.tried, locale) }) : t('no_try')} {one.left && t('admin_left')}
                                            </span>
                                        </div>
                                        <div className='logsx-links-actions'>
                                            <Button.Text size='small' isLoading={busy === one.id} disabled={busy !== null} onClick={() => void retry(one)}>
                                                {t('try_now')}
                                            </Button.Text>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        )}
                        {data && data.count > data.open.length && <p className='logsx-quiet'>{t('admin_count', { shown: data.open.length, count: data.count })}</p>}
                    </Card>
                </div>
            )}
        </PageContentBlock>
    );
}

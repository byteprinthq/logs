import { useExtensionTranslation } from './spoken';

/** The words of resources/lang/<language>/ui.php, from the build. Text for people never stands in the code. */
export function useWords() {
    const { t, locale, ready } = useExtensionTranslation('ui');
    return { locale, ready, t };
}

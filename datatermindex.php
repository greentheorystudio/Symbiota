<?php
include_once(__DIR__ . '/config/symbbase.php');
header('Content-Type: text/html; charset=UTF-8' );

$collid = array_key_exists('collid', $_REQUEST) ? (int)$_REQUEST['collid'] : 0;
$domain = (array_key_exists('domain', $_REQUEST) && $_REQUEST['domain']) ? htmlspecialchars((string)$_REQUEST['domain']) : '';
$term = (array_key_exists('term', $_REQUEST) && $_REQUEST['term']) ? htmlspecialchars((string)$_REQUEST['term']) : '';

if(str_contains($domain, '--')){
    $domainParts = explode('--', $domain);
    [$domain, $term] = $domainParts;
}

$availableDomains = array(
    'occurrence',
    'occurrence-determination',
    'measurement-or-fact',
    'media',
    'occurrence-genetic',
    'occurrence-collecting-event',
    'occurrence-location'
);
if($domain && !in_array($domain, $availableDomains, true)){
    $domain = '';
    $term = '';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['DEFAULT_LANG']; ?>">
    <?php
    include_once(__DIR__ . '/config/header-includes.php');
    ?>
    <head>
        <title><?php echo $GLOBALS['DEFAULT_TITLE']; ?> Data Terms</title>
        <meta name="description" content="<?php echo $GLOBALS['DEFAULT_TITLE']; ?> portal field index">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="<?php echo $GLOBALS['CLIENT_ROOT']; ?>/css/base.css?ver=<?php echo $GLOBALS['CSS_VERSION']; ?>" rel="stylesheet" type="text/css"/>
        <link href="<?php echo $GLOBALS['CLIENT_ROOT']; ?>/css/main.css?ver=<?php echo $GLOBALS['CSS_VERSION']; ?>" rel="stylesheet" type="text/css"/>
        <script type="text/javascript">
            const COLLID = <?php echo $collid; ?>;
            const DOMAIN = '<?php echo $domain; ?>';
            const TERM = '<?php echo $term; ?>';
        </script>
    </head>
    <body class="full-window-mode">
        <a class="screen-reader-only" href="#mainContainer" tabindex="0">Skip to main content</a>
        <div id="mainContainer">
            <div ref="containerRef" class="fullscreen">
                <q-layout view="hHh lpR fFf">
                    <q-header elevated class="bg-primary text-white">
                        <div ref="headerRef">
                            <q-toolbar>
                                <q-toolbar-title>
                                    {{ portalTitle + ' Data Terms' }}
                                </q-toolbar-title>
                                <q-btn dense flat round icon="home" @click="goToHomepage"></q-btn>
                                <q-btn v-if="contentWidth < 1023" dense flat round icon="menu" @click="toggleSidePanel"></q-btn>
                            </q-toolbar>
                            <div class="q-px-sm row justify-end q-gutter-sm">
                                <div v-if="collectionOptionArr.length > 0" class="q-mb-xs col-12 col-sm-6 col-md-4">
                                    <selector-input-element label="Category" :options="categoryOptionArr" :value="selectedCategory" @update:value="updateCategory"></selector-input-element>
                                </div>
                                <div class="q-mb-xs col-12 col-sm-4 col-md-2">
                                    <selector-input-element label="Domain" :options="domainOptionsArr" :value="selectedDomain" @update:value="updateDomain"></selector-input-element>
                                </div>
                            </div>
                        </div>
                    </q-header>
                    <q-drawer show-if-above v-model="showSidePanel" side="right" :behavior="behaviorMode" :width="sidePanelWidth" bordered elevated>
                        <q-table ref="termIndexTableRef" :style="termIndexTableStyle" class="overflow-auto" flat :rows="termIndexDisplayArr" :columns="[]" row-key="key" virtual-scroll binary-state-sort hide-no-data hide-header hide-bottom dense :rows-per-page-options="[0]" separator="none">
                            <template v-slot:body="props">
                                <q-tr :props="props">
                                    <q-td class="text-right">
                                        <div role="button" @click="scrollToTerm(props.row['key'])" aria-label="Scroll to term" tabindex="0" class="cursor-pointer text-h6">{{ props.row['term'] }}</div>
                                    </q-td>
                                </q-tr>
                            </template>
                        </q-table>
                    </q-drawer>
                    <q-page-container>
                        <div ref="contentRef">
                            <q-table :style="termTableStyle" class="overflow-auto" flat :rows="termDisplayArr" :columns="[]" row-key="key" virtual-scroll binary-state-sort grid hide-no-data hide-header hide-bottom :rows-per-page-options="[0]" separator="none">
                                <template #item="props">
                                    <div :ref="(el) => setCardRef(el, props.rowIndex)" class="q-pa-md col-12 grid-style-transition">
                                        <q-card :class="props.selected ? $q.dark.isActive ? 'bg-grey-9' : 'bg-grey-2' : ''">
                                            <q-card-section class="row justify-between">
                                                <div class="text-h5">{{ props.row['header'] }}</div>
                                                <div>
                                                    <div v-if="props.row['source']">
                                                        <a :href="props.row['source']" target="_blank" aria-label="External link: Go to source - Opens in separate tab" tabindex="0"><span class="text-body2 text-bold text-blue-8">Go to source &rarr;</span></a>
                                                    </div>
                                                </div>
                                            </q-card-section>
                                            <q-separator></q-separator>
                                            <q-list dense>
                                                <q-item class="bg-grey-2 row">
                                                    <q-item-section side class="col-2">
                                                        <q-item-label class="text-black text-bold">URI</q-item-label>
                                                    </q-item-section>
                                                    <q-item-section class="col-10">
                                                        <code>
                                                            {{ getTermUri(props.row['key']) }}
                                                            <q-icon role="button" class="q-ml-sm text-grey-8 cursor-pointer" name="content_copy" @click="copyTermUriToClipboard(getTermUri(props.row['key']))">
                                                                <q-tooltip anchor="top middle" self="bottom middle" class="text-body2" :delay="1000" :offset="[10, 10]">
                                                                    Copy to clipboard
                                                                </q-tooltip>
                                                            </q-icon>
                                                        </code>
                                                    </q-item-section>
                                                </q-item>
                                                <q-item class="row">
                                                    <q-item-section side class="col-2">
                                                        <q-item-label class="text-black text-bold">Label</q-item-label>
                                                    </q-item-section>
                                                    <q-item-section class="col-10">
                                                        {{ props.row['label'] }}
                                                    </q-item-section>
                                                </q-item>
                                                <q-item class="bg-grey-2 row">
                                                    <q-item-section side class="col-2">
                                                        <q-item-label class="text-black text-bold">Definition</q-item-label>
                                                    </q-item-section>
                                                    <q-item-section class="col-10">
                                                        {{ props.row['definition'] }}
                                                    </q-item-section>
                                                </q-item>
                                                <q-item class="row">
                                                    <q-item-section side class="col-2">
                                                        <q-item-label class="text-black text-bold">Comments</q-item-label>
                                                    </q-item-section>
                                                    <q-item-section class="col-10">
                                                        {{ props.row['comments'] }}
                                                    </q-item-section>
                                                </q-item>
                                                <q-item class="bg-grey-2 row">
                                                    <q-item-section side class="col-2">
                                                        <q-item-label class="text-black text-bold">Example</q-item-label>
                                                    </q-item-section>
                                                    <q-item-section class="col-10">
                                                        {{ props.row['examples'] }}
                                                    </q-item-section>
                                                </q-item>
                                            </q-list>
                                        </q-card>
                                    </div>
                                </template>
                            </q-table>
                        </div>
                    </q-page-container>
                </q-layout>
            </div>
        </div>
        <?php
        include_once(__DIR__ . '/config/footer-includes.php');
        ?>
        <script src="<?php echo $GLOBALS['CLIENT_ROOT']; ?>/components/input-elements/selectorInputElement.js?ver=<?php echo $GLOBALS['JS_VERSION']; ?>" type="text/javascript"></script>
        <script type="text/javascript">
            const termIndexModule = Vue.createApp({
                components: {
                    'selector-input-element': selectorInputElement
                },
                setup() {
                    const { showNotification } = useCore();
                    const baseStore = useBaseStore();

                    const behaviorMode = Vue.computed(() => {
                        return contentWidth.value > 1023 ? 'desktop' : 'mobile';
                    });
                    const cardRefs = Vue.ref({});
                    const categoryOptionArr = Vue.computed(() => {
                        const defaultOptionArr = [{value: 'global', label: 'Global Terms'}];
                        return defaultOptionArr.concat(collectionOptionArr.value);
                    });
                    const clientRoot = baseStore.getClientRoot;
                    const collectionDataArr = Vue.ref([]);
                    const collectionOptionArr = Vue.computed(() => {
                        const returnArr = [];
                        collectionDataArr.value.forEach((collection) => {
                            let label = '';
                            if(collection['institutioncode'] || collection['collectioncode']){
                                label += '(';
                                if(collection['institutioncode']){
                                    label += collection['institutioncode'];
                                }
                                if(collection['institutioncode'] && collection['collectioncode']){
                                    label += ':';
                                }
                                if(collection['collectioncode']){
                                    label += collection['collectioncode'];
                                }
                                label += ') ';
                            }
                            label += collection['collectionname'];
                            returnArr.push({value: collection['collid'], label: label});
                        });
                        return returnArr;
                    });
                    const containerRef = Vue.ref(null);
                    const contentHeight = Vue.ref(null);
                    const contentRef = Vue.ref(null);
                    const contentWidth = Vue.ref(null);
                    const domainData = Vue.ref({});
                    const domainOptionsArr = Vue.computed(() => {
                        return selectedCategory.value === 'global' ? globalDomainOptionsArr.value : selectedCategoryDomainOptionsArr.value;
                    });
                    const globalDomainOptionsArr = Vue.ref([
                        {value: 'occurrence', label: 'Occurrence'},
                        {value: 'occurrence-determination', label: 'Determination'},
                        {value: 'measurement-or-fact', label: 'Measurement or Fact'},
                        {value: 'media', label: 'Media'},
                        {value: 'occurrence-genetic', label: 'Genetic'},
                        {value: 'occurrence-collecting-event', label: 'Event'},
                        {value: 'occurrence-location', label: 'Location'}
                    ]);
                    const headerArr = Vue.computed(() => {
                        return Object.keys(termDisplayArr.value[0]);
                    });
                    const headerRef = Vue.ref(null);
                    const indexTableRef = Vue.ref(null);
                    const indexTableStyle = Vue.computed(() => {
                        return 'width: ' + sidePanelWidth.value + 'px;height: ' + contentHeight.value + 'px;';
                    });
                    const initialCollId = COLLID;
                    const initialDomain = DOMAIN;
                    const initialTerm = TERM;
                    const portalTitle = baseStore.getDefaultTitle;
                    const selectedCategory = Vue.ref('global');
                    const selectedCategoryDomainOptionsArr = Vue.computed(() => {
                        const returnArr = [];
                        if(selectedCategory.value !== 'global'){
                            if(selectedCollection.value['configjson'].hasOwnProperty('occurrenceMofExtension') && Object.keys(selectedCollection.value['configjson']['occurrenceMofExtension']['dataFields']).length > 0){
                                returnArr.push({value: 'occurrence', label: 'Occurrence'});
                            }
                            if(selectedCollection.value['configjson'].hasOwnProperty('eventMofExtension') && Object.keys(selectedCollection.value['configjson']['eventMofExtension']['dataFields']).length > 0){
                                returnArr.push({value: 'occurrence-collecting-event', label: 'Event'});
                            }
                            if(selectedCollection.value['configjson'].hasOwnProperty('locationMofExtension') && Object.keys(selectedCollection.value['configjson']['locationMofExtension']['dataFields']).length > 0){
                                returnArr.push({value: 'occurrence-location', label: 'Location'});
                            }
                        }
                        return returnArr;
                    });
                    const selectedCollection = Vue.computed(() => {
                        let returnVal = null;
                        if(selectedCategory.value !== 'global'){
                            returnVal = collectionDataArr.value.find(collection => collection['collid'].toString() === selectedCategory.value.toString());
                        }
                        return returnVal;
                    });
                    const selectedDomain = Vue.ref('occurrence');
                    const showSidePanel = Vue.ref(false);
                    const sidePanelWidth = Vue.ref(false);
                    const termDisplayArr = Vue.computed(() => {
                        const returnArr = [];
                        Object.keys(domainData.value).forEach(field => {
                            const fieldData = Object.assign({}, domainData.value[field]);
                            fieldData['key'] = field;
                            if(!fieldData.hasOwnProperty('header') || !fieldData['header']){
                                fieldData['header'] = field;
                            }
                            if(selectedCategory.value !== 'global' && fieldData.hasOwnProperty('definition') && fieldData['definition']){
                                const definitionData = fieldData['definition'];
                                fieldData['definition'] = (definitionData.hasOwnProperty('definition') && definitionData['definition']) ? definitionData['definition'] : null;
                                fieldData['comments'] = (definitionData.hasOwnProperty('comments') && definitionData['comments']) ? definitionData['comments'] : null;
                                fieldData['examples'] = (definitionData.hasOwnProperty('examples') && definitionData['examples']) ? definitionData['examples'] : null;
                                fieldData['source'] = (definitionData.hasOwnProperty('source') && definitionData['source']) ? definitionData['source'] : null;
                            }
                            returnArr.push(fieldData);
                        });
                        returnArr.sort((a, b) => {
                            return a['header'].localeCompare(b['header']);
                        });
                        return returnArr;
                    });
                    const termIndexDisplayArr = Vue.computed(() => {
                        const returnArr = [];
                        Object.keys(domainData.value).forEach(field => {
                            returnArr.push({key: field, term: ((domainData.value[field].hasOwnProperty('header') && domainData.value[field]['header']) ? domainData.value[field]['header'] : field)});
                        });
                        returnArr.sort((a, b) => {
                            return a['term'].localeCompare(b['term']);
                        });
                        return returnArr;
                    });
                    const termIndexTableRef = Vue.ref(null);
                    const termIndexTableStyle = Vue.computed(() => {
                        return 'width: ' + sidePanelWidth.value + 'px;height: ' + contentHeight.value + 'px;';
                    });
                    const termTableStyle = Vue.computed(() => {
                        const width = contentWidth.value > 1023 ? (contentWidth.value - sidePanelWidth.value) : contentWidth.value;
                        return 'width: ' + width + 'px;height: ' + contentHeight.value + 'px;';
                    });

                    function copyTermUriToClipboard(uri) {
                        navigator.clipboard.writeText(uri)
                        .then(() => {
                            showNotification('positive','URL copied successfully');
                        })
                        .catch(() => {
                            showNotification('negative', 'An error occurred while copying the URL to the clipboard');
                        });
                    }

                    function getTermUri(term) {
                        let copyUrl = window.location.href.includes('?') ? (window.location.href.substring(0, window.location.href.indexOf('?')) + '?') : (window.location.href + '?');
                        if(selectedCategory.value !== 'global'){
                            copyUrl += 'collid=' + selectedCategory.value + '&';
                        }
                        copyUrl += 'domain=' + selectedDomain.value + '&';
                        copyUrl += 'term=' + term;
                        return copyUrl;
                    }
                    
                    function goToHomepage() {
                        window.location.href = clientRoot + '/index.php';
                    }

                    function resetScrollers() {
                        const el = cardRefs.value['0'];
                        if(el){
                            const target = Quasar.scroll.getScrollTarget(el);
                            const offset = el.offsetTop;
                            const duration = 1000;
                            Quasar.scroll.setVerticalScrollPosition(target, offset, duration);
                        }
                        termIndexTableRef.value.scrollTo(0);
                    }

                    function scrollToTerm(term) {
                        const termElement = termDisplayArr.value.find(termData => termData['key'] === term);
                        if(termElement){
                            const index = termDisplayArr.value.indexOf(termElement);
                            const el = cardRefs.value[index.toString()];
                            if(el){
                                const target = Quasar.scroll.getScrollTarget(el);
                                const offset = el.offsetTop;
                                const duration = 1000;
                                Quasar.scroll.setVerticalScrollPosition(target, offset, duration);
                            }
                        }
                    }

                    function setCardRef(el, index) {
                        if(el){
                            cardRefs.value[index.toString()] = el;
                        }
                    }

                    function setCollectionDataArr() {
                        const formData = new FormData();
                        formData.append('action', 'getCollectionArr');
                        fetch(collectionApiUrl, {
                            method: 'POST',
                            body: formData
                        })
                        .then((response) => response.json())
                        .then((collectionArr) => {
                            collectionArr.forEach((collection) => {
                                if(
                                    collection['configjson'] &&
                                    ((collection['configjson'].hasOwnProperty('locationMofExtension') && Object.keys(collection['configjson']['locationMofExtension']['dataFields']).length > 0) ||
                                    (collection['configjson'].hasOwnProperty('eventMofExtension') && Object.keys(collection['configjson']['eventMofExtension']['dataFields']).length > 0) ||
                                    (collection['configjson'].hasOwnProperty('occurrenceMofExtension') && Object.keys(collection['configjson']['occurrenceMofExtension']['dataFields']).length > 0))
                                ){
                                    collectionDataArr.value.push(collection);
                                }
                            });
                            if(Number(initialCollId) > 0){
                                selectedCategory.value = initialCollId.toString();
                                if(initialDomain.length > 0){
                                    selectedDomain.value = initialDomain;
                                }
                                else{
                                    selectedDomain.value = domainOptionsArr.value[0]['value'];
                                }
                                setCollectionDomainData();
                                if(initialTerm.length > 0){
                                    setTimeout(() => {
                                        scrollToTerm(initialTerm);
                                    }, 200);
                                }
                            }
                        });
                    }

                    function setDimensions() {
                        contentHeight.value = null;
                        contentWidth.value = null;
                        sidePanelWidth.value = null;
                        if(containerRef.value && contentRef.value){
                            contentWidth.value = containerRef.value.clientWidth;
                            contentHeight.value = window.innerHeight - headerRef.value.clientHeight;
                        }
                        if(contentWidth.value >= 1023){
                            showSidePanel.value = true;
                        }
                        sidePanelWidth.value = 400;
                    }

                    function setCollectionDomainData() {
                        if(selectedDomain.value === 'occurrence'){
                            domainData.value = Object.assign({}, selectedCollection.value['configjson']['occurrenceMofExtension']['dataFields']);
                        }
                        else if(selectedDomain.value === 'occurrence-collecting-event'){
                            domainData.value = Object.assign({}, selectedCollection.value['configjson']['eventMofExtension']['dataFields']);
                        }
                        else if(selectedDomain.value === 'occurrence-location'){
                            domainData.value = Object.assign({}, selectedCollection.value['configjson']['locationMofExtension']['dataFields']);
                        }
                    }

                    function setGlobalDomainData(callback = null) {
                        const dataUrl = fieldDefinitionsUrlPrefix + selectedDomain.value + '.json?ver=' + Date.now();
                        fetch(dataUrl)
                        .then((response) => {
                            return response.ok ? response.json() : null;
                        })
                        .then((data) => {
                            domainData.value = Object.assign({}, data);
                            if(callback){
                                callback();
                            }
                            else{
                                setTimeout(() => {
                                    resetScrollers();
                                }, 200);
                            }
                        });
                    }

                    function toggleSidePanel() {
                        showSidePanel.value = !showSidePanel.value;
                    }

                    function updateCategory(value) {
                        selectedCategory.value = value;
                        selectedDomain.value = domainOptionsArr.value[0]['value'];
                        setDimensions();
                        if(selectedCollection.value){
                            setCollectionDomainData();
                            setTimeout(() => {
                                resetScrollers();
                            }, 200);
                        }
                        else{
                            setGlobalDomainData();
                        }
                    }

                    function updateDomain(value) {
                        selectedDomain.value = value;
                        if(selectedCollection.value){
                            setCollectionDomainData();
                            setTimeout(() => {
                                resetScrollers();
                            }, 200);
                        }
                        else{
                            setGlobalDomainData();
                        }
                    }

                    Vue.onMounted(() => {
                        window.addEventListener('resize', setDimensions);
                        setDimensions();
                        setCollectionDataArr();
                        if(Number(initialCollId) === 0){
                            if(initialDomain.length > 0){
                                selectedDomain.value = initialDomain;
                            }
                            setGlobalDomainData(() => {
                                if(initialTerm.length > 0){
                                    setTimeout(() => {
                                        scrollToTerm(initialTerm);
                                    }, 200);
                                }
                            });
                        }
                    });

                    return {
                        behaviorMode,
                        categoryOptionArr,
                        clientRoot,
                        collectionOptionArr,
                        containerRef,
                        contentRef,
                        contentWidth,
                        domainOptionsArr,
                        headerArr,
                        headerRef,
                        indexTableRef,
                        indexTableStyle,
                        portalTitle,
                        selectedCategory,
                        selectedDomain,
                        showSidePanel,
                        sidePanelWidth,
                        termDisplayArr,
                        termIndexDisplayArr,
                        termIndexTableRef,
                        termIndexTableStyle,
                        termTableStyle,
                        copyTermUriToClipboard,
                        getTermUri,
                        goToHomepage,
                        scrollToTerm,
                        setCardRef,
                        toggleSidePanel,
                        updateCategory,
                        updateDomain
                    }
                }
            });
            termIndexModule.use(Quasar, { config: {} });
            termIndexModule.use(Pinia.createPinia());
            termIndexModule.mount('#mainContainer');
        </script>
    </body>
</html>

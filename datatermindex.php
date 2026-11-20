<?php
include_once(__DIR__ . '/config/symbbase.php');
header('Content-Type: text/html; charset=UTF-8' );

$collid = array_key_exists('collid', $_REQUEST) ? (int)$_REQUEST['collid'] : 0;
$model = (array_key_exists('model', $_REQUEST) && $_REQUEST['model']) ? preg_replace('/[^A-Za-z0-9]/', '', (string)$_REQUEST['model']) : '';
$term = (array_key_exists('term', $_REQUEST) && $_REQUEST['term']) ? preg_replace('/[^A-Za-z0-9]/', '', (string)$_REQUEST['term']) : '';

$availableModels = array('mof', 'occurrence');
if($model && !in_array($model, $availableModels, true)){
    $model = '';
    $term = '';
}
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['DEFAULT_LANG']; ?>">
    <?php
    include_once(__DIR__ . '/config/header-includes.php');
    ?>
    <head>
        <title><?php echo $GLOBALS['DEFAULT_TITLE']; ?> Field Index</title>
        <meta name="description" content="<?php echo $GLOBALS['DEFAULT_TITLE']; ?> portal field index">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="<?php echo $GLOBALS['CLIENT_ROOT']; ?>/css/base.css?ver=<?php echo $GLOBALS['CSS_VERSION']; ?>" rel="stylesheet" type="text/css"/>
        <link href="<?php echo $GLOBALS['CLIENT_ROOT']; ?>/css/main.css?ver=<?php echo $GLOBALS['CSS_VERSION']; ?>" rel="stylesheet" type="text/css"/>
        <script type="text/javascript">
            const COLLID = <?php echo $collid; ?>;
            const MODEL = '<?php echo $model; ?>';
            const TERM = '<?php echo $term; ?>';
        </script>
    </head>
    <body>
        <a class="screen-reader-only" href="#mainContainer" tabindex="0">Skip to main content</a>
        <div id="mainContainer">
            <div ref="containerRef" class="fullscreen">
                <q-layout view="hHh lpR fFf">
                    <q-header elevated class="bg-primary text-white">
                        <q-toolbar>
                            <q-toolbar-title>
                                {{ portalTitle + ' Data Terms' }}
                            </q-toolbar-title>
                            <q-btn dense flat round icon="home" @click="goToHomepage"></q-btn>
                            <q-btn v-if="contentWidth < 1023" dense flat round icon="menu" @click="toggleSidePanel"></q-btn>
                        </q-toolbar>
                    </q-header>
                    <q-drawer show-if-above v-model="showSidePanel" side="right" :behavior="behaviorMode" :width="sidePanelWidth" bordered elevated>
                        <!-- drawer content -->
                    </q-drawer>
                    <q-page-container>
                        <div ref="contentRef" class="fit">

                        </div>
                    </q-page-container>
                </q-layout>
            </div>
        </div>
        <?php
        include_once(__DIR__ . '/config/footer-includes.php');
        ?>
        <script type="text/javascript">
            const termIndexModule = Vue.createApp({
                setup() {
                    const baseStore = useBaseStore();
                    const collectionStore = useCollectionStore();

                    const behaviorMode = Vue.computed(() => {
                        return contentWidth.value > 1023 ? 'desktop' : 'mobile';
                    });
                    const clientRoot = baseStore.getClientRoot;
                    const collId = COLLID;
                    const containerRef = Vue.ref(null);
                    const contentHeight = Vue.ref(null);
                    const contentRef = Vue.ref(null);
                    const contentWidth = Vue.ref(null);
                    const model = MODEL;
                    const portalTitle = baseStore.getDefaultTitle;
                    const showSidePanel = Vue.ref(false);
                    const sidePanelWidth = Vue.ref(false);
                    const term = TERM;

                    function goToHomepage() {
                        window.location.href = clientRoot + '/index.php';
                    }

                    function setDimensions() {
                        contentHeight.value = null;
                        contentWidth.value = null;
                        sidePanelWidth.value = null;
                        if(containerRef.value && contentRef.value){
                            contentWidth.value = containerRef.value.clientWidth;
                            contentHeight.value = contentRef.value.clientHeight
                        }
                        if(contentWidth.value >= 1023){
                            showSidePanel.value = true;
                        }
                        if(contentWidth.value >= 1200){
                            sidePanelWidth.value = 500;
                        }
                        else{
                            sidePanelWidth.value = 400;
                        }
                        console.log(contentWidth.value);
                    }

                    function toggleSidePanel() {
                        showSidePanel.value = !showSidePanel.value;
                    }

                    Vue.onMounted(() => {
                        window.addEventListener('resize', setDimensions);
                        setDimensions();
                        /*if(Number(collId) > 0){
                            collectionStore.setCollection(collId, () => {
                                if(!isEditor.value){
                                    window.location.href = clientRoot + '/index.php';
                                }
                            });
                        }
                        else if(model !== ''){
                            setModelFieldData();
                        }
                        else{
                            window.location.href = clientRoot + '/index.php';
                        }*/
                    });

                    return {
                        behaviorMode,
                        clientRoot,
                        containerRef,
                        contentRef,
                        contentWidth,
                        portalTitle,
                        showSidePanel,
                        sidePanelWidth,
                        goToHomepage,
                        toggleSidePanel
                    }
                }
            });
            termIndexModule.use(Quasar, { config: {} });
            termIndexModule.use(Pinia.createPinia());
            termIndexModule.mount('#mainContainer');
        </script>
    </body>
</html>

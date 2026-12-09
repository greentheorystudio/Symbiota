const collectionMetadataBlock = {
    props: {
        collectionData: {
            type: Object,
            default: {}
        }
    },
    template: `
        <div class="column">
            <div v-if="collectionData['fulldescription']" v-html="collectionData['fulldescription']"></div>
            <div v-if="collectionData['contact'] || collectionData['email']">
                <span class="text-body1 text-bold">Contact: </span>
                <span v-if="collectionData['contact']">{{ collectionData['contact'] }}</span>
                <span v-if="collectionData['contact'] && collectionData['email']"> (</span>
                <span v-if="collectionData['email']">{{ collectionData['email'] }}</span>
                <span v-if="collectionData['contact'] && collectionData['email']">)</span>
            </div>
            <template v-if="Number(collectionData.iid) > 0">
                <span class="text-body1 text-bold">Address: </span>
                <div class="q-ml-lg column">
                    <div>
                        {{ collectionData['institutionname'] }}
                    </div>
                    <div v-if="collectionData['institutionname2']">
                        {{ collectionData['institutionname2'] }}
                    </div>
                    <div v-if="collectionData['address1']">
                        {{ collectionData['address1'] }}
                    </div>
                    <div v-if="collectionData['address2']">
                        {{ collectionData['address2'] }}
                    </div>
                    <div v-if="collectionData['city'] || collectionData['stateprovince'] || collectionData['postalcode']">
                        <template v-if="collectionData['city']">
                            {{ collectionData['city'] + ((collectionData['stateprovince'] || collectionData['postalcode']) ? ', ' : '') }}
                        </template>
                        <template v-if="collectionData['stateprovince']">
                            {{ collectionData['stateprovince'] + (collectionData['postalcode'] ? '   ' : '') }}
                        </template>
                        <template v-if="collectionData['postalcode']">
                            {{ collectionData['postalcode'] }}
                        </template>
                    </div>
                    <div v-if="collectionData['country']">
                        {{ collectionData['country'] }}
                    </div>
                </div>
            </template>
            <div v-if="collectionData['homepage']">
                <span class="text-body1 text-bold">Home Page: </span>
                <a :href="collectionData['homepage']" target="_blank" aria-label="Go to collection homepage - Opens in separate tab" tabindex="0">
                    {{ collectionData['homepage'] }}
                </a>
            </div>
            <div v-if="collectionData['colltype']">
                <span class="text-body1 text-bold">Collection Type: </span>{{ collectionData['colltype'] }}
            </div>
            <div v-if="collectionData['managementtype']">
                <span class="text-body1 text-bold">Management: </span>
                <span v-if="collectionData['managementtype'] === 'Live Data'">Live data managed directly within data portal</span>
                <span v-else>Data snapshot from an external data source</span>
            </div>
            <div v-if="collectionData['uploaddate']">
                <span class="text-body1 text-bold">Last Update: </span>{{ collectionData['uploaddate'] }}
            </div>
            <div v-if="collectionData['managementtype'] && collectionData['managementtype'] === 'Live Data' && collectionData['guid']">
                <span class="text-body1 text-bold">Global Unique Identifier: </span>{{ collectionData['guid'] }}
            </div>
            <div v-if="collectionData['dwcaurl']">
                <span class="text-body1 text-bold">DwC-Archive Publishing: </span>
                <a :href="(clientRoot + '/collections/misc/datapublisher.php')" tabindex="0">
                    {{ (clientRoot + '/collections/misc/datapublisher.php') }}
                </a>
            </div>
            <div v-if="collectionData['managementtype'] && collectionData['managementtype'] === 'Live Data'">
                <span class="text-body1 text-bold">Live Data Download: </span>
                <a role="button" class="text-blue-8 text-bold cursor-pointer" @click="processLiveDataDownload(collectionData['collid']);" @keyup.enter="processLiveDataDownload(collectionData['collid']);" tabindex="0">
                    Data Archive File
                </a>
            </div>
            <div>
                <span class="text-body1 text-bold">Digital Metadata: </span>
                <a class="text-blue-8 text-bold" :href="(clientRoot + '/emlhandler.php?collid=' + collectionData['collid'])" target="_blank" aria-label="View EML file - Opens in separate tab" tabindex="0">
                    [EML File]
                </a>
                <a v-if="dataTermsExist" class="q-ml-sm text-blue-8 text-bold" :href="(clientRoot + '/datatermindex.php?collid=' + collectionData['collid'])" target="_blank" aria-label="View data terms - Opens in separate tab" tabindex="0">
                    [Data Terms]
                </a>
            </div>
            <div v-if="collectionData['rights'] && rightsTerms.hasOwnProperty(collectionData['rights'])" class="column">
                <div class="row q-gutter-sm">
                    <span class="text-body1 text-bold">Usage Rights: </span>
                    <a :href="collectionData['rights']" target="_blank" aria-label="View usage rights - Opens in separate tab" tabindex="0">
                        {{ rightsTerms[collectionData['rights']]['title'] }}
                    </a>
                    <a class="text-blue-8 text-bold" :href="rightsTerms[collectionData['rights']]['url']" target="_blank" aria-label="View usage rights legal text - Opens in separate tab" tabindex="0">
                        [Full legal code]
                    </a>
                </div>
                <div class="q-pl-md">
                    {{ rightsTerms[collectionData['rights']]['def'] }}
                </div>
            </div>
            <div v-if="collectionData['rightsholder']">
                <span class="text-body1 text-bold">Rights Holder: </span>{{ collectionData['rightsholder'] }}
            </div>
            <div v-if="collectionData['accessrights']">
                <span class="text-body1 text-bold">Access Rights: </span>{{ collectionData['accessrights'] }}
            </div>
        </div>
    `,
    setup(props) {
        const { hideWorking, showWorking } = useCore();
        const baseStore = useBaseStore();
        const searchStore = useSearchStore();

        const clientRoot = baseStore.getClientRoot;
        const dataTermsExist = Vue.computed(() => {
            let returnVal = false;
            if(props.collectionData['configjson']){
                if(props.collectionData['configjson'].hasOwnProperty('locationMofExtension') && Object.keys(props.collectionData['configjson']['locationMofExtension']['dataFields']).length > 0){
                    returnVal = true;
                }
                if(props.collectionData['configjson'].hasOwnProperty('eventMofExtension') && Object.keys(props.collectionData['configjson']['eventMofExtension']['dataFields']).length > 0){
                    returnVal = true;
                }
                if(props.collectionData['configjson'].hasOwnProperty('occurrenceMofExtension') && Object.keys(props.collectionData['configjson']['occurrenceMofExtension']['dataFields']).length > 0){
                    returnVal = true;
                }
            }
            return returnVal;
        });
        const rightsTerms = baseStore.getRightsTerms;

        function processLiveDataDownload(collid){
            showWorking();
            const requestOptions = {
                filename: 'data_archive_',
                identifications: 1,
                media: 1,
                genetic: 1,
                mof: 1,
                schema: 'native',
                spatial: false,
                type: 'zip',
                output: null
            };
            searchStore.initializeSearchStorage(0);
            searchStore.updateSearchTerms('collid', collid);
            searchStore.processDownloadRequest(requestOptions, (filename, dataBlob) => {
                hideWorking();
                if(dataBlob !== null){
                    const objectUrl = window.URL.createObjectURL(dataBlob);
                    const anchor = document.createElement('a');
                    anchor.href = objectUrl;
                    anchor.download = (filename + '.' + requestOptions['type']);
                    document.body.appendChild(anchor);
                    anchor.click();
                    anchor.remove();
                }
            });
        }

        return {
            clientRoot,
            dataTermsExist,
            rightsTerms,
            processLiveDataDownload
        }
    }
};

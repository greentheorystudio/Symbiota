const collectionMetadataBlock = {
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
                <a role="button" class="cursor-pointer" @click="processLiveDataDownload(collectionData['collid']);" @keyup.enter="processLiveDataDownload(collectionData['collid']);" tabindex="0">
                    DwC-Archive File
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
    setup() {
        const { hideWorking, showWorking } = useCore();
        const baseStore = useBaseStore();
        const collectionStore = useCollectionStore();
        const searchStore = useSearchStore();

        const clientRoot = baseStore.getClientRoot;
        const collectionData = Vue.computed(() => collectionStore.getCollectionData);
        const dataTermsExist = Vue.computed(() => {
            return (Object.keys(eventDataFields.value).length > 0 || Object.keys(locationDataFields.value).length > 0 || Object.keys(occurrenceDataFields.value).length > 0);
        });
        const eventDataFields = Vue.computed(() => collectionStore.getEventMofDataFields);
        const locationDataFields = Vue.computed(() => collectionStore.getLocationMofDataFields);
        const occurrenceDataFields = Vue.computed(() => collectionStore.getOccurrenceMofDataFields);
        const rightsTerms = baseStore.getRightsTerms;

        function processLiveDataDownload(collid){
            showWorking();
            const requestOptions = {
                filename: ('occurrence_data_DwCA_' + searchStore.getDateTimeString),
                identifications: 1,
                media: 1,
                mof: 1,
                schema: 'dwc',
                spatial: false,
                type: 'zip',
                output: null
            };
            const formData = new FormData();
            formData.append('starr', '{"db":["' + Number(collid) + '"]}');
            formData.append('options', JSON.stringify(requestOptions));
            formData.append('action', 'processSearchDownload');
            fetch(searchServiceApiUrl, {
                method: 'POST',
                body: formData
            })
            .then((response) => {
                return response.ok ? response.blob() : null;
            })
            .then((blob) => {
                hideWorking();
                if(blob !== null){
                    const objectUrl = window.URL.createObjectURL(blob);
                    const anchor = document.createElement('a');
                    anchor.href = objectUrl;
                    anchor.download = requestOptions.filename;
                    document.body.appendChild(anchor);
                    anchor.click();
                    anchor.remove();
                }
            });
        }

        return {
            clientRoot,
            collectionData,
            dataTermsExist,
            rightsTerms,
            processLiveDataDownload
        }
    }
};

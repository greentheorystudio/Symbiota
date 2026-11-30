const useBaseStore = Pinia.defineStore('base', {
    state: () => ({
        activateExsiccati: ACTIVATE_EXSICCATI,
        adminEmail: ADMIN_EMAIL,
        appEnabled: APP_ENABLED,
        clientRoot: CLIENT_ROOT,
        defaultCollectionCategoryId: DEFAULT_COLLECTION_CATEGORY_ID,
        defaultLanguage: DEFAULT_LANG,
        defaultLanguageData: DEFAULT_LANG_DATA,
        defaultTitle: DEFAULT_TITLE,
        emailConfigured: EMAIL_CONFIGURED,
        gbifCredentialsConfigured: GBIF_CREDENTIALS_CONFIGURED,
        gbifPublishingConfigured: GBIF_PUBLISHING_CONFIGURED,
        glossaryModuleIsActive: GLOSSARY_MOD_IS_ACTIVE,
        imageTagOptions: IMAGE_TAG_OPTIONS,
        jsVersion: JS_VERSION,
        keyModuleIsActive: KEY_MOD_IS_ACTIVE,
        maxUploadFilesize: MAX_UPLOAD_FILESIZE,
        occurrenceProcessingStatusOptions: PROCESSING_STATUS_OPTIONS,
        rightsTerms: RIGHTS_TERMS,
        showPasswordReset: SHOW_PASSWORD_RESET,
        stadiaMapLayersActive: STADIA_MAP_LAYERS_ACTIVE,
        symbUid: SYMB_UID,
        taxonomicRanks: TAXONOMIC_RANKS,
        taxonomicTags: {
            cahr: 'CA Heritage Rank',
            carpr: 'CA Rare Plant Rank',
            casls: 'CA State Listing Status',
            cnddb: 'CNDDB Element Code',
            col: 'Catalogue of Life ID',
            itis: 'ITIS TSN',
            iucn: 'IUCN Red List Category',
            usda: 'USDA Symbol',
            usfrs: 'US Federal Regulatory Status',
            worms: 'WoRMS Aphia ID'
        },
        usagePolicyUrl: USAGE_POLICY_URL,
        userDisplayName: USER_DISPLAY_NAME,
        userRights: {},
        validUser: VALID_USER
    }),
    getters: {
        getActivateExsiccati(state) {
            return state.activateExsiccati;
        },
        getAdminEmail(state) {
            return state.adminEmail;
        },
        getAppEnabled(state) {
            return state.appEnabled;
        },
        getClientRoot(state) {
            return state.clientRoot;
        },
        getDefaultCollectionCategoryId(state) {
            return state.defaultCollectionCategoryId;
        },
        getDefaultLanguage(state) {
            return state.defaultLanguage;
        },
        getDefaultLanguageId(state) {
            return state.defaultLanguageData.hasOwnProperty('id') ? state.defaultLanguageData['id'] : null;
        },
        getDefaultLanguageName(state) {
            return state.defaultLanguageData.hasOwnProperty('name') ? state.defaultLanguageData['name'] : null;
        },
        getDefaultTitle(state) {
            return state.defaultTitle;
        },
        getEmailConfigured(state) {
            return state.emailConfigured;
        },
        getGbifCredentialsConfigured(state) {
            return state.gbifCredentialsConfigured;
        },
        getGbifPublishingConfigured(state) {
            return state.gbifPublishingConfigured;
        },
        getGlossaryModuleIsActive(state) {
            return state.glossaryModuleIsActive;
        },
        getImageTagOptions(state) {
            return state.imageTagOptions;
        },
        getJsVersion(state) {
            return state.jsVersion;
        },
        getKeyModuleIsActive(state) {
            return state.keyModuleIsActive;
        },
        getMaxUploadFilesize(state) {
            return state.maxUploadFilesize;
        },
        getOccurrenceProcessingStatusOptions(state) {
            return state.occurrenceProcessingStatusOptions;
        },
        getRightsTerms(state) {
            return state.rightsTerms;
        },
        getRightsTermsOptions(state) {
            const returnArr = [];
            if(state.rightsTerms && Object.keys(state.rightsTerms).length > 0){
                Object.keys(state.rightsTerms).forEach(url => {
                    state.rightsTerms[url]['baseUrl'] = url;
                    returnArr.push(state.rightsTerms[url]);
                });
            }
            return returnArr;
        },
        getShowPasswordReset(state) {
            return state.showPasswordReset;
        },
        getStadiaMapLayersActive(state) {
            return state.stadiaMapLayersActive;
        },
        getSymbUid(state) {
            return state.symbUid;
        },
        getTaxonomicRanks(state) {
            return state.taxonomicRanks;
        },
        getTaxonomicTags(state) {
            return state.taxonomicTags;
        },
        getUsagePolicyUrl(state) {
            return state.usagePolicyUrl;
        },
        getUserDisplayName(state) {
            return state.userDisplayName;
        },
        getUserRights(state) {
            return state.userRights
        },
        getValidUser(state) {
            return state.validUser;
        }
    },
    actions: {
        getFieldDefinitionUri(fieldDefinition) {
            let baseUri = window.location.origin + this.getClientRoot + '/datatermindex.php?';
            if(fieldDefinition.hasOwnProperty('collid') && Number(fieldDefinition.collid) > 0){
                baseUri += 'collid=' + fieldDefinition.collid + '&';
            }
            baseUri += 'domain=' + fieldDefinition.domain + '&term=' + fieldDefinition.key;
            return baseUri;
        },
        getGlobalConfigValue(prop, callback) {
            const formData = new FormData();
            formData.append('action', 'getGlobalConfigValue');
            formData.append('prop', prop);
            fetch(configurationsApiUrl, {
                method: 'POST',
                body: formData
            })
            .then((response) => {
                return response.ok ? response.text() : null;
            })
            .then((resStr) => {
                callback(resStr);
            });
        },
        setUserRights() {
            const formData = new FormData();
            formData.append('action', 'getCurrentUserRights');
            fetch(permissionApiUrl, {
                method: 'POST',
                body: formData
            })
            .then((response) => {
                return response.ok ? response.json() : null;
            })
            .then((resObj) => {
                this.userRights = Object.assign({}, resObj);
            });
        },
        logout() {
            const url = profileApiUrl + '?action=logout';
            fetch(url)
            .then(() => {
                window.location.href = this.clientRoot + '/index.php';
            })
        },
    }
});

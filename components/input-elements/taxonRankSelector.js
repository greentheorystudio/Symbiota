const taxonRankSelector = {
    props: {
        clearable: {
            type: Boolean,
            default: false
        },
        definition: {
            type: Object,
            default: null
        },
        disabled: {
            type: Boolean,
            default: false
        },
        kingdomId: {
            type: Number,
            default: null
        },
        label: {
            type: String,
            default: null
        },
        rankIdFilterArr: {
            type: Array,
            default: []
        },
        tabindex: {
            type: Number,
            default: 0
        },
        value: {
            type: Number,
            default: null
        }
    },
    template: `
        <q-select v-model="selectedOption" outlined dense options-dense input-debounce="500" bg-color="white" popup-content-class="z-top" behavior="menu" input-class="z-top" :options="rankOptions" option-value="rankid" option-label="rankname" :label="label" @update:model-value="processChange" :tabindex="tabindex" :readonly="disabled">
            <template v-if="!disabled && (definition || (clearable && value))" v-slot:append>
                <q-icon role="button" v-if="definition" name="help" class="cursor-pointer" @click="openDefinitionPopup();" @keyup.enter="openDefinitionPopup();" aria-label="See field definition" :tabindex="tabindex">
                    <q-tooltip anchor="top middle" self="bottom middle" class="text-body2" :delay="1000" :offset="[10, 10]">
                        See field definition
                    </q-tooltip>
                </q-icon>
                <q-icon role="button" v-if="clearable && value" name="cancel" class="cursor-pointer" @click="clearValue();" @keyup.enter="clearValue();" aria-label="Clear value" :tabindex="tabindex">
                    <q-tooltip anchor="top middle" self="bottom middle" class="text-body2" :delay="1000" :offset="[10, 10]">
                        Clear value
                    </q-tooltip>
                </q-icon>
            </template>
        </q-select>
        <template v-if="definition">
            <q-dialog class="z-top" v-model="displayDefinitionPopup" persistent aria-label="Definition pop up">
                <q-card class="sm-popup">
                    <div class="row justify-end items-start map-sm-popup">
                        <div>
                            <q-btn square dense color="red" text-color="white" icon="fas fa-times" @click="displayDefinitionPopup = false" aria-label="Close definition pop up" :tabindex="tabindex"></q-btn>
                        </div>
                    </div>
                    <div class="q-pa-sm column q-gutter-sm">
                        <div class="text-h6">{{ label }}</div>
                        <template v-if="definition.definition">
                            <div>
                                <span class="text-bold">Definition: </span>{{ definition.definition }}
                            </div>
                        </template>
                        <template v-if="definition.comments">
                            <div>
                                <span class="text-bold">Comments: </span>{{ definition.comments }}
                            </div>
                        </template>
                        <template v-if="definition.examples">
                            <div>
                                <span class="text-bold">Examples: </span>{{ definition.examples }}
                            </div>
                        </template>
                        <div>
                            <a :href="getFieldDefinitionUri(definition)" target="_blank" aria-label="External link: Open full definition - Opens in separate tab" :tabindex="tabindex"><span class="text-bold">Open full definition</span></a>
                        </div>
                    </div>
                </q-card>
            </q-dialog>
        </template>
    `,
    setup(props, context) {
        const baseStore = useBaseStore();

        const displayDefinitionPopup = Vue.ref(false);
        const propsRefs = Vue.toRefs(props);
        const rankOptionData = Vue.ref({});
        const rankOptions = Vue.computed(() => {
            const returnArr = [];
            Object.keys(rankOptionData.value).forEach((rankid) => {
                if(!props.rankIdFilterArr.includes(Number(rankid))){
                    returnArr.push(rankOptionData.value[rankid]);
                }
            });
            return returnArr;
        });
        const selectedOption = Vue.computed(() => {
            return rankOptions.value.find(option => Number(option['rankid']) === Number(props.value));
        });

        Vue.watch(propsRefs.kingdomId, () => {
            setRankOptions();
        });

        function clearValue() {
            processChange(null);
        }

        function getFieldDefinitionUri(definition) {
            return baseStore.getFieldDefinitionUri(definition);
        }

        function openDefinitionPopup() {
            displayDefinitionPopup.value = true;
        }

        function processChange(value) {
            context.emit('update:value', value);
        }

        function setRankOptions() {
            const url = taxonRankApiUrl + '?action=getRankArr&kingdomid=' + props.kingdomId;
            fetch(url)
            .then((response) => {
                if(response.ok){
                    return response.json();
                }
            })
            .then((data) => {
                rankOptionData.value = data;
            });
        }

        Vue.onMounted(() => {
            setRankOptions();
        });

        return {
            displayDefinitionPopup,
            rankOptions,
            selectedOption,
            clearValue,
            getFieldDefinitionUri,
            openDefinitionPopup,
            processChange
        }
    }
};

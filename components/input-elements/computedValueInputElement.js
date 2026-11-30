const computedValueInputElement = {
    props: {
        definition: {
            type: Object,
            default: null
        },
        label: {
            type: String,
            default: ''
        },
        maxValue: {
            type: Number,
            default: null
        },
        minValue: {
            type: Number,
            default: null
        },
        tabindex: {
            type: Number,
            default: 0
        },
        value: {
            type: String,
            default: null
        }
    },
    template: `
        <q-input outlined :bg-color="backgroundColor" v-model="value" :label="label" bg-color="white" :readonly="true" :tabindex="tabindex" dense>
            <template v-if="definition" v-slot:append>
                <q-icon role="button" v-if="definition" name="help" class="cursor-pointer" @click="openDefinitionPopup();" @keyup.enter="openDefinitionPopup();" aria-label="See field definition" :tabindex="tabindex">
                    <q-tooltip anchor="top middle" self="bottom middle" class="text-body2" :delay="1000" :offset="[10, 10]">
                        See field definition
                    </q-tooltip>
                </q-icon>
            </template>
        </q-input>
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
    setup(props) {
        const baseStore = useBaseStore();

        const backgroundColor = Vue.computed(() => {
            let returnVal;
            if(validValue.value){
                returnVal = 'green-1';
            }
            else{
                returnVal = 'red-2';
            }
            return returnVal;
        });
        const displayDefinitionPopup = Vue.ref(false);
        const validValue = Vue.computed(() => {
            let returnVal = true;
            if(props.maxValue || props.minValue){
                if(props.maxValue && (Number(props.value) > Number(props.maxValue))){
                    returnVal = false;
                }
                if(returnVal && props.minValue && (Number(props.value) < Number(props.minValue))){
                    returnVal = false;
                }
            }
            return returnVal;
        });

        function getFieldDefinitionUri(definition) {
            return baseStore.getFieldDefinitionUri(definition);
        }

        function openDefinitionPopup() {
            displayDefinitionPopup.value = true;
        }

        return {
            backgroundColor,
            displayDefinitionPopup,
            getFieldDefinitionUri,
            openDefinitionPopup
        }
    }
};

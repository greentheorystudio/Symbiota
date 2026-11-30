const checkboxInputElement = {
    props: {
        definition: {
            type: Object,
            default: null
        },
        disabled: {
            type: Boolean,
            default: false
        },
        label: {
            type: String,
            default: ''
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
        <div ref="containerRef" class="row inline q-gutter-x-xs self-center" :style="containerStyle">
            <div class="text-subtitle1">
                <q-checkbox v-model="checkboxValue" :label="label" :disable="disabled" @update:model-value="processValueChange" :tabindex="tabindex" dense></q-checkbox>
            </div>
            <div v-if="!disabled && definition" class="self-center">
                <q-icon role="button" name="help" size="sm" class="cursor-pointer q-ma-none" color="grey-7" @click="openDefinitionPopup();" @keyup.enter="openDefinitionPopup();" aria-label="See field definition" :tabindex="tabindex"></q-icon>
            </div>
        </div>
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

        const checkboxValue = Vue.ref(false);
        const containerRef = Vue.ref(null);
        const containerStyle = Vue.ref(null);
        const displayDefinitionPopup = Vue.ref(false);
        const propsRefs = Vue.toRefs(props);

        Vue.watch(propsRefs.value, () => {
            setCheckboxValue();
        });

        function getFieldDefinitionUri(definition) {
            return baseStore.getFieldDefinitionUri(definition);
        }

        function openDefinitionPopup() {
            displayDefinitionPopup.value = true;
        }

        function processValueChange(val) {
            setCheckboxValue();
            context.emit('update:value', (val ? 1 : null));
        }

        function setCheckboxValue() {
            checkboxValue.value = Number(props.value) === 1;
        }

        function setContainerStyle() {
            containerStyle.value = null;
            if(containerRef.value && containerRef.value.clientHeight && containerRef.value.clientHeight > 0){
                containerStyle.value = 'height:' + (containerRef.value.clientHeight) + 'px;';
            }
        }

        Vue.onMounted(() => {
            setContainerStyle();
            window.addEventListener('resize', setContainerStyle);
            setCheckboxValue();
        });

        return {
            checkboxValue,
            containerRef,
            containerStyle,
            displayDefinitionPopup,
            getFieldDefinitionUri,
            openDefinitionPopup,
            processValueChange
        }
    }
};

// stores/user.js
import { reactive, ref, watch } from "vue";

export class PersisState {
    constructor() {
        const data =
            JSON.parse(localStorage.getItem(this.constructor.name)) || null;
        this.state = ref(data);
        watch(
            () => this.state.value,
            (v) => {
                localStorage.setItem(this.constructor.name, JSON.stringify(v));
            }
        );
    }
    setState(stateable) {
        this.state.value = stateable(this.state.value);
        return this;
    }
}

export class State {
    constructor(data) {
        this.state = ref(data);
    }

    setState(stateable) {
        this.state.value = stateable(this.state.value);
        return this;
    }
}
<template>
  <k-field
    :id="id"
    :help="help"
    :input="false"
    :label="label"
    :name="name"
    type="openinghours"
    class="k-we-are-open-panel-section"
  >
    <WeAreOpenOpenHoursSection
      :subtitle="openHoursSubtitle"
      :open-hours="localOpenHours"
      :default-start-time="defaultStartTime"
      :default-end-time="defaultEndTime"
      :allow-multiple-slots="isPro"
      @update:openHours="localOpenHours = $event"
    />

    <footer v-if="computedHasChanges" class="k-we-are-open-panel-section-footer">
      <k-button-group>
        <k-button icon="check" :disabled="computedIsSaving" @click="save">
          {{ $t("save") }}
        </k-button>
        <k-button icon="undo" :disabled="computedIsSaving" @click="revert">
          {{ $t("discard") }}
        </k-button>
      </k-button-group>
    </footer>
  </k-field>
</template>

<script>
import openHoursEditorMixin from "../mixins/openHoursEditorMixin.js";
import WeAreOpenOpenHoursSection from "./WeAreOpenOpenHoursSection.vue";

/**
 * Blueprint field wrapper (`type: openinghours`) — lets We Are Open be
 * dropped into any blueprint (site.yml, a page, ...) instead of only living
 * in its own dedicated view. Holds no form value: it saves through the
 * plugin's own API route via openHoursEditorMixin, like the view does.
 */
export default {
  components: { WeAreOpenOpenHoursSection },
  mixins: [openHoursEditorMixin],

  // The form passes an `input` listener to every field; declaring it keeps
  // Vue 3 from attaching it to the root element, where native input events
  // from the editor would mark the page as changed.
  emits: ["input"],

  props: {
    id: String,
    name: String,
    label: String,
    help: String,
    isPro: { type: Boolean, default: false },
    openHours: { type: Array, default: () => [] },
    defaultStartTime: { type: String, default: "08:00:00" },
    defaultEndTime: { type: String, default: "17:00:00" },
  },

  created() {
    this.initOpenHours(this.openHours);
  },
};
</script>

<style>
.k-we-are-open-panel-section-footer {
  display: flex;
  justify-content: flex-end;
  margin-top: 0.75rem;
}
</style>

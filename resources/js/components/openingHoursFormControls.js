import $ from "jquery";

const openingHoursFormControls = () => {
    const updateVisibility = (contextForm) => {
        const inputGroup = $(contextForm).find(".js-input-group").filter(function () {
            return !$(this).closest(".modal__general__content").length;
        });
        const languagesInputGroup = $(contextForm).find(".js-input-group-languages");
        const seasonalComponents = $(contextForm).find(".js-seasonal-component");
        const chipsContainer = $(contextForm).find(".js-chips-container");

        const isTemporarilyClosed = $(contextForm).find(".js-is-temporarily-closed").is(":checked");
        const isOccasionalOnly = $(contextForm).find(".js-is-occasional-only").is(":checked");

        if (isTemporarilyClosed) {
            inputGroup
                .not($(contextForm).find(".js-is-temporarily-closed").closest(".js-input-group"))
                .hide();
            chipsContainer.hide();
        } else if (isOccasionalOnly) {
            inputGroup
                .not($(contextForm).find(".js-is-occasional-only").closest(".js-input-group"))
                .not($(contextForm).find(".js-is-temporarily-closed").closest(".js-input-group"))
                .not(languagesInputGroup)
                .hide();
            chipsContainer.show();
            $(contextForm).find(".js-is-occasional-only").closest(".js-input-group")
                .add($(contextForm).find(".js-is-temporarily-closed").closest(".js-input-group"))
                .add(languagesInputGroup)
                .show();
        } else {
            inputGroup.show();
            chipsContainer.show();
        }

        const isSeasonalChecked = $(contextForm).find("input[type='radio'][name='is_seasonal']:checked").val() === "1";
        if (isSeasonalChecked) {
            seasonalComponents.removeClass("d-none");
        } else {
            seasonalComponents.addClass("d-none");
        }
    };

    $("form").each(function () {
        const form = this;
        $(form).find(".js-is-temporarily-closed, .js-is-occasional-only, input[type='radio'][name='is_seasonal']")
            .on("change", () => updateVisibility(form));

        updateVisibility(form);
    });
};

openingHoursFormControls();

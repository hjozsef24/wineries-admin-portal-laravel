import $ from "jquery";

const servicesFormControl = () => {
    $(".js-accordion-body").each(function () {
        const $this = $(this);

        const isActive = $this.find(
            ".js-is-active-checkbox input[type=checkbox]"
        );
        const warmKitchen = $this.find(".js-warm-kitchen-checkbox");
        const warmOrdered = $this.find(".js-warm-ordered-checkbox");

        isActive.on("change", function () {
            if (isActive.is(":checked")) {
                $this
                    .find("input, select, textarea")
                    .not(isActive)
                    .prop("disabled", false)
                    .prop("readonly", false);

                $this
                    .find("input[type=checkbox][name*='tour_options']")
                    .each(function () {
                        const $subIsActive = $(this);
                        const $participantsInput = $subIsActive
                            .closest(".input__group")
                            .nextAll(".input__group")
                            .first()
                            .find("input[name*='number_of_participants']");

                        if ($subIsActive.is(":checked")) {
                            $participantsInput.prop("readonly", false);
                        } else {
                            $participantsInput.prop("readonly", true).val("");
                        }
                    });
            } else {
                $this
                    .find("input, select, textarea")
                    .not(isActive)
                    .prop("disabled", true)
                    .prop("readonly", true)
                    .val("")
                    .prop("checked", false);
            }
        });

        warmKitchen.on("change", function () {
            if ($(this).is(":checked")) {
                warmOrdered.prop("checked", false);
            }
        });

        warmOrdered.on("change", function () {
            if ($(this).is(":checked")) {
                warmKitchen.prop("checked", false);
            }
        });

        $this
            .find("input[type=checkbox][name*='tour_options']")
            .on("change", function () {
                const $subIsActive = $(this);
                const $participantsInput = $subIsActive
                    .closest(".input__group")
                    .nextAll(".input__group")
                    .first()
                    .find("input[name*='number_of_participants']");

                if (isActive.is(":checked") && $subIsActive.is(":checked")) {
                    $participantsInput.prop("readonly", false);
                } else {
                    $participantsInput.prop("readonly", true).val("");
                }
            });

        isActive.trigger("change");
        $this
            .find("input[type=checkbox][name*='tour_options']")
            .trigger("change");
    });
};

servicesFormControl();

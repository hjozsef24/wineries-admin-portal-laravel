import $ from "jquery";

function renderChipsFromCheckboxes($wrapper) {
    const $chipsContainer = $wrapper.find(".js-chips-container");
    $chipsContainer.empty();

    const $checkboxes = $wrapper.find("input[type='checkbox']:checked");

    $checkboxes.each(function () {
        const $checkbox = $(this);
        const key = $checkbox.attr("name");
        const value = $checkbox.val();
        const label = $wrapper
            .find(`label[for="${$checkbox.attr("id")}"]`)
            .text()
            .trim();

        if (value === "other") return;

        const $chip = $(`
            <div class="chip" data-name="${key}" data-value="${value}">
                <p class="chip__label">${label}</p>
                <button class="btn chip__remove" aria-label="Eltávolítás">&times;</button>
            </div>
        `);

        $chipsContainer.append($chip);
    });

    const $otherInput = $wrapper.find(".js-other-language-input");
    const $otherCheckbox = $wrapper.find(
        "input[type='checkbox'][value='other']"
    );

    if ($otherInput.length) {
        if ($otherInput.val().trim() !== "" || $otherCheckbox.is(":checked")) {
            $otherInput.removeClass("disabled").prop("disabled", false);

            if ($otherInput.val().trim() !== "") {
                const value = $otherInput.val().trim();
                const $chip = $(`
                    <div class="chip" data-name="other_language" data-value="${value}">
                        <p class="chip__label">${value}</p>
                        <button class="btn chip__remove" aria-label="Eltávolítás">&times;</button>
                    </div>
                `);
                $chipsContainer.append($chip);
            }
        } else {
            $otherInput.addClass("disabled").prop("disabled", true);
        }
    }

    $chipsContainer
        .off("click", ".chip__remove")
        .on("click", ".chip__remove", function () {
            const $chip = $(this).closest(".chip");
            const name = $chip.data("name");
            const value = $chip.data("value");

            if (name === "other_language") {
                $otherInput.val("").addClass("disabled").prop("disabled", true);
                $otherCheckbox.prop("checked", false);
            } else {
                $wrapper
                    .find(`input[name='${name}'][value='${value}']`)
                    .prop("checked", false);
            }

            renderChipsFromCheckboxes($wrapper);
        });
}

$(document).on(
    "change input",
    ".js-checkbox-list-modal input, .js-other-language-input",
    function () {
        const $wrapper = $(this).closest(".js-checkbox-list-wrapper");
        renderChipsFromCheckboxes($wrapper);
    }
);

$(".js-checkbox-list-wrapper").each(function () {
    renderChipsFromCheckboxes($(this));
});

import $ from "jquery";

const customDropdown = () => {
    const customDropdownElement = $(".js-custom-dropdown");

    customDropdownElement.each(function () {
        const customDropdown = $(this);
        const selectedOption = customDropdown.find(".selected-option");
        const dropdownList = customDropdown.find(".dropdown-list");
        const originalSelect = customDropdown.find(".original-select");

        let isOpen = false;

        const preselected = dropdownList.find(".is-selected");
        if (preselected.length) {
            const selectedValue = preselected.data("value");
            const selectedText = preselected.text();

            selectedOption.text(selectedText);
            originalSelect.val(selectedValue);
            customDropdown.addClass("has-selected");
        }

        selectedOption.on("click", function (event) {
            event.stopPropagation();

            if (isOpen) {
                dropdownList.slideUp();
                customDropdown.removeClass("is-active");
            } else {
                dropdownList.slideDown();
                customDropdown.addClass("is-active");
            }

            isOpen = !isOpen;
        });

        dropdownList.on("click", "p", function (event) {
            event.stopPropagation();
            const $this = $(this);
            const selectedValue = $this.data("value");
            const selectedText = $this.text();

            selectedOption.text(selectedText);
            originalSelect.val(selectedValue);

            dropdownList.slideUp();
            customDropdown.removeClass("is-active");

            if (selectedValue != "placeholder") {
                customDropdown.addClass("has-selected");
            } else {
                customDropdown.removeClass("has-selected");
            }

            dropdownList.find("p").removeClass("is-selected");
            $this.addClass("is-selected");

            isOpen = false;
            dropdownList.trigger("change");
        });

        $(document).on("click", function (event) {
            if (
                !customDropdown.is(event.target) &&
                customDropdown.has(event.target).length === 0
            ) {
                if (isOpen) {
                    dropdownList.slideUp();
                    customDropdown.removeClass("is-active");
                    isOpen = false;
                }
            }
        });
    });
};

customDropdown();

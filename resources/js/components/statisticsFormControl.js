import $ from "jquery";

const statisticsFormControl = () => {
    const customDropdownElement = $(".js-custom-dropdown");
    const otherWineRoute = $(".js-other-wine-route");
    const isMemberofWineRouteRadio = $("input[name=is_member_of_wine_route]");

    function toggleOtherInput(dropdown) {
        const preselected = dropdown.find(".dropdown-list .is-selected");
        const selectedValue = preselected.data("value");

        if (selectedValue == "other") {
            dropdown.parent().next().removeClass("d-none");
        } else {
            dropdown.parent().next().not(".always-visible").addClass("d-none");
        }
    }

    customDropdownElement.each(function () {
        const customDropdown = $(this);
        const dropdownList = customDropdown.find(".dropdown-list");

        dropdownList.on("change", function () {
            toggleOtherInput(customDropdown);
        });

        toggleOtherInput(customDropdown);
    });

    function toggleWineRoutesList() {
        const isMemberofWineRouteChecked =
            isMemberofWineRouteRadio.filter(":checked").val() === "1";

        if (isMemberofWineRouteChecked) {
            otherWineRoute.removeClass("d-none");
        } else {
            otherWineRoute.addClass("d-none");
        }
    }

    isMemberofWineRouteRadio.on("change", toggleWineRoutesList);

    toggleWineRoutesList();
};

statisticsFormControl();

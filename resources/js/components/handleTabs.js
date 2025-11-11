import $ from "jquery";

const handleTabs = () => {
    const tabHeaderItem = $(".js-tabs-header-item");
    const tabBodyItem = $(".js-tabs-body-item");

    tabHeaderItem.on("click", function () {
        var tabId = $(this).data("tab");

        tabHeaderItem.removeClass("active");
        $(this).addClass("active");

        tabBodyItem.removeClass("active");
        $("#" + tabId).addClass("active");
    });
};

handleTabs();

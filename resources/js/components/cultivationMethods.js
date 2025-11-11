import $ from "jquery";

const cultivationMethods = () => {
    const conventional = $("#cultivation_methods-conventional");
    const organic = $("#cultivation_methods-organic");
    const biodynamic = $("#cultivation_methods-biodynamic");
    const certificationFileInput = $(".js-cultivation-certification");

    if (organic.is(":checked") || biodynamic.is(":checked")) {
        certificationFileInput.removeClass("d-none");
    } else {
        certificationFileInput.addClass("d-none");
    }

    conventional.on("change", function () {
        if ($(this).is(":checked")) {
            organic.prop("checked", false);
            biodynamic.prop("checked", false);
            certificationFileInput.addClass("d-none");
        }
    });

    organic.add(biodynamic).on("change", function () {
        if (organic.is(":checked") || biodynamic.is(":checked")) {
            conventional.prop("checked", false);
            certificationFileInput.removeClass("d-none");
        } else {
            certificationFileInput.addClass("d-none");
        }
    });
};

cultivationMethods();

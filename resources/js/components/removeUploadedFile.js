import $ from "jquery";

const removeUploadedFile = () => {
    const button = $(".js-remove-file");

    button.on("click", function () {
        var index = $(this).data("index");
        var $previewItem = $(this).closest(".js-preview-item");
        var $removeInput = $previewItem.find(
            `.js-remove-flag[data-index="${index}"]`
        );

        $removeInput.val("1");
        $previewItem.hide();
    });
};

removeUploadedFile();

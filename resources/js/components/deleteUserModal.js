import $ from "jquery";

const deleteUserModal = () => {
    const html = $("html");
    const modal = $(".js-delete-user-modal");
    const closeModalButton = modal.find(".js-close-modal");
    const openModalButton = $(".js-open-delete-user-modal");
    const wineryNamePlaceholder = $(".js-winery-name-placeholder");
    const confirmDeleteButton = modal.find(".js-delete-user");
    const resultModal = $(".js-delete-user-result-modal");
    const reloadPageButton = $(".js-reload-page");
    const resultCloseButton = resultModal.find(".js-close-modal");

    let currentUserId = null;

    openModalButton.on("click", function (e) {
        e.preventDefault();
        html.addClass("has-blur");
        modal.addClass("is-active");

        const wineryTitle = $(this).attr("data-title") || "";
        currentUserId = $(this).attr("data-id");

        let wineryNameText = wineryTitle
            ? `a(z) ${wineryTitle}`
            : "a felhasználót";
        wineryNamePlaceholder.text(wineryNameText);
    });

    closeModalButton.on("click", function (e) {
        e.preventDefault();
        html.removeClass("has-blur");
        modal.removeClass("is-active");
    });

    confirmDeleteButton.on("click", function (e) {
        e.preventDefault();
        if (!currentUserId) return;

        modal.find(".btn").addClass("disabled");

        $.ajax({
            url: `/admin/boraszatok/${currentUserId}`,
            type: "DELETE",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (data) {
                console.log(data);
                if (data.success) {
                    resultModal.find(".js-success").removeClass("d-none");
                } else {
                    resultModal.find(".js-error").removeClass("d-none");
                }

                modal.removeClass("is-active");
                resultModal.addClass("is-active");
                currentUserId = null;
            },
            error: function () {
                modal.removeClass("is-active");
                resultModal.find(".js-error").removeClass("d-none");
                resultModal.addClass("is-active");
                currentUserId = null;
            },
        });
    });

    reloadPageButton.on("click", function (e) {
        e.preventDefault();
        location.reload();
    });

    resultCloseButton.on("click", function (e) {
        e.preventDefault();
        location.reload();
    });
};

deleteUserModal();

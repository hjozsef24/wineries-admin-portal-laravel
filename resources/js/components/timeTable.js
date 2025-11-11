import $ from "jquery";

const timeTable = () => {
    const timeTableWrapper = $(".timetable__wrapper");

    timeTableWrapper.on("change", "input[type=checkbox]", function () {
        var $row = $(this).closest(".timetable__row");
        var isClosed = $(this).is(":checked");

        $row.find(".opening-hours-open, .opening-hours-close").prop(
            "disabled",
            isClosed
        );
    });
};

timeTable();

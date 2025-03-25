jQuery(document).ready(function ($) {
    /* Get initial step count */
    var aptoStepIndex = $("#apto-tour-steps-container .apto-tour-step").length;

    $("#apto-add-tour-step").click(function () {
        /* Get template */
        var aptoTemplate = $("#apto-tour-step-template").html();
        /* Replace placeholder index */
        aptoTemplate = aptoTemplate.replace(/TEMPLATE_INDEX/g, aptoStepIndex);

        $("#apto-tour-steps-container").append(aptoTemplate);
        aptoStepIndex++;
    });

    /* Remove step */
    $(document).on("click", ".apto-remove-tour-step", function () {
        $(this).closest(".apto-tour-step").remove();
    });
});

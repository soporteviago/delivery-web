$("#open-close").change((e) => {
    let state = e.target.checked;

    if (state == true) {
        $(".popup-highlights__show").css("display", "block");
    } else {
        $(".popup-highlights__show").css("display", "none");
    }
});

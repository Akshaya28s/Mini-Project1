function togglePassword() {
    const password = document.getElementById("password");

    if (!password) return;

    password.type = password.type === "password" ? "text" : "password";
}
document.addEventListener("DOMContentLoaded", function () {
    const candidates = document.querySelectorAll(
        'input[name="candidate"]'
    );

    const selectedCandidate = document.getElementById("selectedCandidate");
    const selectionCount = document.getElementById("selectionCount");
    const submitVote = document.getElementById("submitVote");

    candidates.forEach(function (candidate) {
        candidate.addEventListener("change", function () {
            selectedCandidate.textContent = candidate.value;
            selectionCount.textContent = "1 Selected";
            submitVote.disabled = false;
        });
    });

    const voteForm = document.getElementById("voteForm");

    if (voteForm) {
        voteForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const selected = document.querySelector(
                'input[name="candidate"]:checked'
            );

            if (selected) {
                alert(
                    "Demo: Your vote for " +
                    selected.value +
                    " has been recorded successfully!"
                );
            }
        });
    }
});

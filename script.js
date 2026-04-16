// Simple validation before submit
document.getElementById("quizForm").addEventListener("submit", function(e) {
    let totalQuestions = document.querySelectorAll(".question-box").length;
    let answered = document.querySelectorAll("input[type=radio]:checked").length;

    if (answered < totalQuestions) {
        alert("Please answer all questions before submitting!");
        e.preventDefault();
    }
});
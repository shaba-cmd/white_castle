document.addEventListener('DOMContentLoaded', function() {
    const questions = document.querySelectorAll('.faq__question');
    
    questions.forEach(question => {
        question.addEventListener('click', function() {
            questions.forEach(otherQuestion => {
                if (otherQuestion !== this) {
                    otherQuestion.classList.remove('active');
                    otherQuestion.nextElementSibling.classList.remove('active');
                }
            });
            
            this.classList.toggle('active');
            const answer = this.nextElementSibling;
            answer.classList.toggle('active');
        });
    });
});
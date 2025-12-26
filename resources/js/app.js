import './bootstrap';

const initRoleToggle = () => {
    const roleSelect = document.querySelector('[data-role-select]');
    const studentFields = document.querySelector('[data-student-fields]');

    if (!roleSelect || !studentFields) {
        return;
    }

    const toggleFields = () => {
        const isStudent = roleSelect.value === 'student';
        studentFields.style.display = isStudent ? 'block' : 'none';
        studentFields.querySelectorAll('input').forEach((input) => {
            input.required = isStudent;
        });
    };

    roleSelect.addEventListener('change', toggleFields);
    toggleFields();
};

const initQuizBuilder = () => {
    const form = document.querySelector('[data-quiz-builder]');
    if (!form) {
        return;
    }

    const container = form.querySelector('[data-questions-container]');
    const questionTemplate = document.getElementById('question-template');
    const answerTemplate = document.getElementById('answer-template');
    const addQuestionButton = form.querySelector('[data-add-question]');

    if (!container || !questionTemplate || !answerTemplate || !addQuestionButton) {
        return;
    }

    const updateQuestionNumbers = () => {
        const questions = Array.from(container.querySelectorAll('[data-question]'));
        questions.forEach((questionEl, index) => {
            const numberEl = questionEl.querySelector('[data-question-number]');
            if (numberEl) {
                numberEl.textContent = `${index + 1}`;
            }
        });

        const canRemove = questions.length > 1;
        questions.forEach((questionEl) => {
            const removeButton = questionEl.querySelector('[data-remove-question]');
            if (removeButton) {
                removeButton.classList.toggle('hidden', !canRemove);
            }
        });
    };

    const updateAnswerControls = (questionEl) => {
        const answers = Array.from(questionEl.querySelectorAll('[data-answer]'));
        const canRemove = answers.length > 3;

        answers.forEach((answerEl, index) => {
            const radio = answerEl.querySelector('input[type="radio"]');
            const textInput = answerEl.querySelector('input[type="text"]');
            const removeButton = answerEl.querySelector('[data-remove-answer]');

            const questionIndex = questionEl.dataset.questionIndex;
            if (radio) {
                radio.name = `questions[${questionIndex}][correct]`;
                radio.value = index;
                radio.required = index === 0;
            }

            if (textInput) {
                textInput.name = `questions[${questionIndex}][answers][${index}][text]`;
                textInput.placeholder = `Reponse ${String.fromCharCode(65 + index)}`;
            }

            if (removeButton) {
                removeButton.classList.toggle('hidden', !canRemove);
            }
        });
    };

    const bindQuestion = (questionEl, questionIndex) => {
        questionEl.dataset.questionIndex = questionIndex;
        updateAnswerControls(questionEl);

        const addAnswerButton = questionEl.querySelector('[data-add-answer]');
        if (addAnswerButton) {
            addAnswerButton.addEventListener('click', () => {
                const answers = questionEl.querySelectorAll('[data-answer]');
                if (answers.length >= 4) {
                    return;
                }

                const html = answerTemplate.innerHTML
                    .replace(/__INDEX__/g, questionIndex)
                    .replace(/__A_INDEX__/g, answers.length);
                const wrapper = document.createElement('div');
                wrapper.innerHTML = html.trim();
                const answerEl = wrapper.firstElementChild;
                questionEl.querySelector('[data-answers]')?.appendChild(answerEl);
                updateAnswerControls(questionEl);
            });
        }

        questionEl.addEventListener('click', (event) => {
            const removeAnswerButton = event.target.closest('[data-remove-answer]');
            if (removeAnswerButton) {
                const answers = questionEl.querySelectorAll('[data-answer]');
                if (answers.length <= 3) {
                    return;
                }
                removeAnswerButton.closest('[data-answer]')?.remove();
                updateAnswerControls(questionEl);
            }

            const removeQuestionButton = event.target.closest('[data-remove-question]');
            if (removeQuestionButton) {
                const questions = container.querySelectorAll('[data-question]');
                if (questions.length <= 1) {
                    return;
                }
                questionEl.remove();
                updateQuestionNumbers();
            }
        });
    };

    const existingQuestions = Array.from(container.querySelectorAll('[data-question]'));
    let questionIndex = existingQuestions.length;

    existingQuestions.forEach((questionEl, index) => {
        const dataIndex = Number(questionEl.dataset.questionIndex);
        const resolvedIndex = Number.isNaN(dataIndex) ? index : dataIndex;
        bindQuestion(questionEl, resolvedIndex);
    });

    const addQuestion = () => {
        const html = questionTemplate.innerHTML.replace(/__INDEX__/g, questionIndex);
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const questionEl = wrapper.firstElementChild;
        container.appendChild(questionEl);
        bindQuestion(questionEl, questionIndex);
        questionIndex += 1;
        updateQuestionNumbers();
    };

    addQuestionButton.addEventListener('click', addQuestion);

    if (existingQuestions.length === 0) {
        addQuestion();
    }

    updateQuestionNumbers();
};

const initQuizTimer = () => {
    const timer = document.querySelector('[data-quiz-timer]');
    const display = document.querySelector('[data-quiz-timer-display]');
    const form = document.querySelector('[data-quiz-form]');

    if (!timer || !display || !form) {
        return;
    }

    const durationMinutes = Number(timer.dataset.duration || 0);
    let remaining = Math.max(durationMinutes * 60, 0);

    const render = () => {
        const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
        const seconds = String(remaining % 60).padStart(2, '0');
        display.textContent = `${minutes}:${seconds}`;
    };

    render();

    const interval = setInterval(() => {
        remaining -= 1;
        if (remaining <= 0) {
            clearInterval(interval);
            display.textContent = '00:00';
            form.submit();
            return;
        }
        render();
    }, 1000);
};

document.addEventListener('DOMContentLoaded', () => {
    initRoleToggle();
    initQuizBuilder();
    initQuizTimer();
});

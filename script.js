<<<<<<< HEAD

=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
const company = "Cynaris Solutions";
let internName = "Monisha";

console.log(`Welcome to ${company}, ${internName}!`);
console.log("Welcome to my HTML5 Responsive Website!");

const heading = document.querySelector(".hero h1");
console.log(heading.textContent);

// Array destructuring
<<<<<<< HEAD

const heading = document.querySelector(".site-header h1");

console.log(heading.textContent);



=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
const skills = ["HTML", "CSS", "JavaScript"];
const [firstSkill, secondSkill, thirdSkill] = skills;
console.log(firstSkill, secondSkill, thirdSkill);

// Object destructuring (renamed to avoid clashing with window.name / window.location)
<<<<<<< HEAD

=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
const intern = {
    name: "Monisha",
    role: "Full Stack Developer Intern",
    location: "Bengaluru"
};
const { name: internFullName, role, location: city } = intern;
console.log(internFullName, role, city);

// Arrow function
<<<<<<< HEAD
const { name, role, location } = intern;

console.log(name, role, location);


=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
const greet = (name) => {
    return `Hello ${name}, welcome!`;
};
console.log(greet("Monisha"));

// filter, map, reduce
<<<<<<< HEAD

=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
const numbers = [10, 20, 30, 40, 50];
console.log("Filtered:", numbers.filter(num => num > 20));
console.log("Mapped:", numbers.map(num => num * 2));
console.log("Total:", numbers.reduce((sum, num) => sum + num, 0));

// Greeting button
<<<<<<< HEAD
// Filter
const filteredNumbers = numbers.filter(num => num > 20);

console.log("Filtered:", filteredNumbers);

// Map
const mappedNumbers = numbers.map(num => num * 2);

console.log("Mapped:", mappedNumbers);

// Reduce
const total = numbers.reduce((sum, num) => sum + num, 0);

console.log("Total:", total);


=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
const button = document.querySelector("#greetingButton");
const message = document.querySelector("#greetingMessage");

button.addEventListener("click", () => {
    message.textContent = greet("Monisha");
});

// Theme toggle
const themeBtn = document.getElementById("themeBtn");

themeBtn.addEventListener("click", () => {
    document.body.classList.toggle("dark-theme");
<<<<<<< HEAD
});

const themeBtn = document.getElementById("themeBtn");

themeBtn.addEventListener("click", function () {

    document.body.classList.toggle("dark-theme");

=======
>>>>>>> e864da6 (feat': javascript-fundamentals week-2-day-3 complete)
});
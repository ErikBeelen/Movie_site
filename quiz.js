let vragen = 0;
let correct_antw = 0;

const origineleQuizHTML = document.getElementById("quiz").innerHTML;

const questions = [
    {
        vraag: "In welke film speelt Leonardo DiCaprio de rol van Jack Dawson?",
        optie: ["Titanic", "Inception", "The Revenant", "The Wolf of Wall Street"],
        antw: "Titanic"
    },
    {
        vraag: "Hoe heet de stad in 'The Dark Knight'?",
        optie: ["Metropolis", "Gotham City", "Star City", "Central City"],
        antw: "Gotham City"
    },
    {
        vraag: "In welke film speelt Will Smith de rol van een genie?",
        optie: ["Men in Black", "The Pursuit of Happyness", "Aladdin", "I, Robot"],
        antw: "Aladdin"
    },
    {
        vraag: "Hoe heet het hoofdpersoon uit 'The Lion King'?",
        optie: ["Simba", "Mufasa", "Scar", "Zazu"],
        antw: "Simba"
    },
    {
        vraag: "Wie speelde de rol van 'Jack Sparrow' in 'Pirates of the Caribbean'?",
        optie: ["Johnny Depp", "Orlando Bloom", "Harrison Ford", "Brad Pitt"],
        antw: "Johnny Depp"
    },
];

function startquiz() {
    vragen = 0;
    correct_antw = 0;
    // Verbergt de start en welkom id
    document.getElementById("welkom").style.display = "none";
    document.getElementById("start").style.display = "none";
    document.getElementById("quiz").style.display = "block";

    laadvragen();
}

function laadvragen() {
    const vraag = questions [vragen];
    document.getElementById("getal").textContent = `${vragen + 1} / ${questions.length}`;
    document.getElementById("vraag").textContent = `Vraag ${vragen + 1}: ${vraag.vraag}`;
    const optie_lijst = document.getElementById("optie");
    optie_lijst.innerHTML = ""; // Maak de lijst leeg voor nieuwe vraag

    vraag.optie.forEach(optie => {
        const li = document.createElement("li")
        li.textContent = optie;
        li.onclick = () => checkanswer(optie, li);
        optie_lijst.appendChild(li); // Voeg het item toe aan de lijst
    });

    document.getElementById("resultaat").textContent = "";  // Maak resultaat leeg
    document.getElementById("volgend").style.display = "none";  // Verberg de volgende knop
}

function checkanswer(gekozen, li_element) {
    const vraag = questions[vragen];
    const resultaat = document.getElementById("resultaat");

    const opties = document.querySelectorAll("#optie li");
    opties.forEach(option => {
        option.style.pointerEvents = "none";

        // Toon het juiste antwoord in groen
        if (option.textContent === vraag.antw) {
            option.style.backgroundColor = "green";
        }
    });

    if (gekozen === vraag.antw) {
        resultaat.textContent = "Correct! 🎉";
        correct_antw++;
    } else {
        resultaat.textContent = `Fout! Het juiste antwoord is: ${vraag.antw}`;
        li_element.style.backgroundColor = "red"; // alleen jouw foute keuze rood
    }

    document.getElementById("volgend").style.display = "block";
}


function volgend_vraag() {
    vragen++;
    if (vragen < questions.length) {
        laadvragen();
    } else {
        let eindtekst = `<h2 style="Color: #f1c40f" >Gefeliciteerd! Je hebt de quiz voltooid!</h2>`;

        if (correct_antw === questions.length) {
            eindtekst += `<p style="color: #f1c40f;"><strong>Perfect! Je heb alles goed 🎯</strong></p>`;
        } else if (correct_antw <= questions.length / 2) {
            eindtekst += `<p style="color: #f1c40f;"><strong>Jammer! Volgend keer beter 😅</strong></p>`;
        } else {
            eindtekst += `<p style="color: #f1c40f;"><strong>Goed gedaan! Bijna alles goed 💪</strong></p>`;
        }
        
        document.getElementById("quiz").innerHTML = eindtekst;
        document.getElementById("button").style.display = "block";
    }
}

function restartQuiz() {
    vragen = 0;
    correct_antw = 0; // of correct_antw = 0;
    document.getElementById("button").style.display = "none";
    document.getElementById("quiz").innerHTML = origineleQuizHTML;
    startquiz();
}

function exitQuiz() {
    document.getElementById("quiz").style.display = "none";
    document.getElementById("button").style.display = "none";
    document.getElementById("welkom").style.display = "block";
    document.getElementById("start").style.display = "inline-block";
    vragen = 0;
    correct_antw = 0;
    document.getElementById("quiz").innerHTML = origineleQuizHTML;
}
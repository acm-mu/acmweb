<div>
<?php require_once $_SERVER['DOCUMENT_ROOT'] . "/include/header.php"; ?>
<link rel="stylesheet" type="text/css" href="/css/competition.css?css_version=2">
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>

<style>
    .row {
        display: flex;
    }

    .column {
        flex: 33.33%;
        padding: 5px;
    }
</style>

<h1 class="title" page="competition">
    2027 Wisconsin-Dairyland Programming Competition
</h1>

<center>
    <div class='reg_message' style="display: block" id="reg-open-soon">
        <h2>Registration will open soon!</h2>
        <p>Registration for the 2027 competition will open soon!</p>
    </div>
    <div class='reg_message' style="display: none" id="reg-open">
        <h2>Registration is open!</h2>
        <p>Registration for the 2027 competition is now open.  Teams can register here.  Registration is open until March 17th, 2027 11:59 PM Central Time!</p>
    </div>
    <div class='reg_message' style="display: none" id="reg-live">
        <h2>Competition Day!</h2>
        <p>Head over to <a href="https://codeabac.us" target="_blank">Abacus</a></p>
    </div>
    <div class='reg_message' style="display: none" id="reg-ended">
        <h2>Registration has ended!</h2>
        <!-- <p>Head over to <a href="https://codeabac.us" target="_blank">Abacus</a> to start practicing for the big day!</p> -->
    </div>
    <div class='reg_message' style="display: none" id="comp-end">
        <h2>The <span class="competition-year"></span> Wisconsin-Dairyland Programming Competition has ended!</h2>
        <p>Check back here next year for more information on next year's competition!</p>
    </div>
    <br />
    <!-- <a href="/archive/prep/q0">
        <button class="java">Java Preparation</button>
    </a-->
    <!--<a href="https://codeabac.us/blue/practice">
        <button class="abacus">>_ Abacus</button>
    </a>-->
    <!--a href="/scratch_prep">
        <button class="scratch">Scratch Preparation</button>
    </a-->
</center>

<p>
    Marquette University chapters of ACM, ACM-W, and Upsilon Pi Epsilon welcome high school students to participate in a morning of computer science problem solving, design, and storytelling! 
    Students will have the opportunity to demonstrate their skills in Java, Python, or Scratch; or use their abilities in the general areas covered by AP Computer Science Principles. 
    This year we are planning on holding both virtual and in-person options for the competition on April 14th, 2027.
    <br /> <br />

    This Years Wisconsin-Dairyland Competition will feature three divisions:

    <br />
</p>

<h2>Blue Division (Java/Python)</h2>
<p>
    A traditional team-based programming competition, modeled on the Association for Computing Machinery (ACM) International Collegiate Programming Contest (ICPC). 
    Teams of 3 or 4 students will have three hours and two computer workstations to collaboratively solve problems similar in scope to Advanced Placement Computer Science (AP CS) exam questions. 
    Points will be awarded based on the number of problems correctly solved and the time taken to submit a working solution, with appropriate penalties for incorrect submissions. 
    Development environments available will only include <a href="https://www.eclipse.org/" target="_blank" rel="noreferrer">Eclipse</a>. 
    We recognize schools might use different IDE’s but due to the increase of AI presence in other tools, we are only allowing Eclipse this year.
</p>

<h2>Gold Division (Scratch)</h2>
<p>
     Teams of 2 or 3 students will have three hours and one computer workstation to implement <a href="https://scratch.mit.edu/" target="_blank" rel="noreferrer">Scratch</a> challenges.  
     Submissions will be judged on use of key Scratch constructs, creativity, and theme correspondence (how closely submitted projects complete the posed task). 
     This division will be suitable for introductory students with any level of familiarity with Scratch. 
     Students <b>MUST</b> bring their own laptops to compete in this division.
</p>

<h2>Eagle Division (AP CSP) (Different from last year)</h2>
<p>
    Teams of 2 or 3 students will be working together to solve one challenge statement and present their solution, similar to the concepts tested in the AP Computer Science Principles exam. 
    This year we are changing this division slightly and rather than one general problem, we are requiring a business proposal. 
    We will give students a client and a problem to solve that includes computer science. 
    Students will have 2 hours to create a proposal and then present to 2 panels of judges. 
    We will also have some specific requirements announced day of, like budgeting, requirements, models and more. 
    Students must bring their own laptop. 
    While access to the internet is permitted, AI is prohibited, and teams will be disqualified if they use it. 
</p>
<h2>Artificial Intelligence Policy</h2>
<p>
    We are not allowing the use of AI at our competition. 
    Violation of this policy may result in immediate disqualification of the team. 
    Virtual students are held to the same academic integrity standards. 
    We understand that AI is a tool, but in order to prevent unfair advantages or different models, we want to see what students accomplish on their own. 
</p>

<h2>Logistics</h2>
<h3>Location</h3>
<p>
    <b>Marquette University or Virtually</b>
</p>
<p>
    1313 W. Wisconsin Ave, Milwaukee, WI 53233 (Katharine Reed Cudahy Hall).  
    We are offering a virtual option for teams who otherwise cannot make it in-person on the day of the competition.
</p>
<h3>Date:</h3>
<p>Wednesday, April 14th, 2027</p>

<h3>Schedule:</h3>
<ul>
    <li>Registration/Welcome: <b>8:00 AM - 8:30 AM</b></li>
    <li>Eagle Division: </li>
    <ul>
        <li>Competition: <b>8:30 AM - 10:30 AM</b></li>
        <li>Judging and Presentations: <b>10:30 AM - 12:30 PM</b></li>
    </ul>
    <li>Blue/Gold Division: <b>8:30 AM - 9:00 AM</b></li>
    <ul>
        <li>Practice Problems: <b>8:30 AM - 9:00 AM</b></li>
        <li>Competition: <b>9:00 AM - 12:00 PM</b></li>
        <li>Scoreboard Turns Off: <b>11:30 AM</b></li>
    </ul>
    <li>Lunch: <b>12:15 PM - 1:00 PM</b></li>
    <li>Awards: <b>1:00 PM - 2:00 PM</b></li>
</ul>
    

<!-- <div>
    <center>
        <h3>Our Sponsors</h3>
        <div class="row">
            <div class="column">
                <img src="/assets/nmspons.png" alt="NM Sponsor" style="width: 100%; max-width: 500px;">
            </div>
            <div class="column">
                <img src="/assets/ulinespons.png" alt="Uline Sponsor" style="width: 100%; max-width: 500px;">
            </div>    
        </div>
    </center>
</div> -->

<?php require_once $_SERVER['DOCUMENT_ROOT'] . "/include/footer.php"; ?>
</div>

<script>
function setRegistrationDate(sDate, eDate, cDate) {
    var startDate = moment(sDate, "YYYY/MM/DD hh:mm:ss");
    var endDate = moment(eDate, "YYYY/MM/DD hh:mm:ss");
    var compDate = moment(cDate, "YYYY/MM/DD hh:mm:ss");
    var today = moment();

    var regEnds = document.getElementsByClassName("reg-end");
    for (ele in regEnds) {
        regEnds[ele].textContent = endDate.format("MMMM Do YYYY, h:mm A");
    }

    var regStarts = document.getElementsByClassName("reg-start");
    for (ele in regStarts) {
        regStarts[ele].textContent = startDate.format("MMMM Do YYYY, h:mm A");
    }

    if(today.isBefore(startDate)) {
        document.getElementById("reg-section").style.display = "block";
        document.getElementById("reg-coming-soon").style.display = "block";
        document.getElementById("reg-open-soon").style.display = "block";
    } else if (today.isAfter(startDate) && today.isBefore(endDate)) {
        document.getElementById("reg-section").style.display = "block";
        document.getElementById("reg-button").style.display = "block";
        document.getElementById("reg-open").style.display = "block";
    } else if (today.isAfter(endDate) && today.isBefore(compDate)) {
        document.getElementById("reg-ended").style.display = "block";
    } else if(today.isAfter(compDate.add(1, 'days'))) {
        document.getElementById("comp-end").style.display = "block";
    }
}

function setCompetitionDate(date) {
    var parsedDate = moment(date, "YYYY/MM/DD hh:mm:ss");
    var year = parsedDate.year();

    var compYears = document.getElementsByClassName("competition-year");
    for (ele in compYears) {
        compYears[ele].textContent = year;
    }    

    document.getElementById("competition-date").textContent = parsedDate.format("dddd, MMMM Do YYYY");
}

fetch('/api/competition')
    .then(response => response.json())
    .then(data => {
        var regStartDate = "";
        var regEndDate = "";
        var compDate = "";

        Object.entries(data).forEach((entry) => {
            const [key, value] = entry;
            if(value.setting === "COMPETITION_DATE") {
                compDate = value.value;
                setCompetitionDate(value.value);
            } else if (value.setting === "REGISTRATION_START") {
                regStartDate = value.value;
            } else if (value.setting === "REGISTRATION_END") {
                regEndDate = value.value;
            }
        });

        setRegistrationDate(regStartDate, regEndDate, compDate);
    });
</script>


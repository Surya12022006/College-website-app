<?php
require 'header.php';
?>
<section class="section departments">
    <h2>Departments</h2>
    <div class="tabs" role="tablist" aria-label="College departments">
        <button class="tab active" data-dept="cse">CSE</button>
        <button class="tab" data-dept="ece">ECE</button>
        <button class="tab" data-dept="mech">MECH</button>
        <button class="tab" data-dept="civil">CIVIL</button>
    </div>
    <div class="tab-content" id="deptContent">
        <div class="dept-pane" id="cse" style="display:block;">
            <h3>Computer Science & Engineering</h3>
            <p>Focus on software systems, AI, data science, and cybersecurity. Hands-on labs and industry projects.</p>
        </div>
        <div class="dept-pane" id="ece" style="display:none;">
            <h3>Electronics & Communication Engineering</h3>
            <p>Study hardware design, embedded systems, signal processing and communications.</p>
        </div>
        <div class="dept-pane" id="mech" style="display:none;">
            <h3>Mechanical Engineering</h3>
            <p>Mechanical systems, manufacturing, robotics, thermodynamics and CAD.</p>
        </div>
        <div class="dept-pane" id="civil" style="display:none;">
            <h3>Civil Engineering</h3>
            <p>Structural design, construction management, environmental and infrastructure development.</p>
        </div>
    </div>
</section>
<?php require 'footer.php'; ?>
<?php
session_start();
include 'databases/config.php';
if ($_SESSION['SID'] == session_id()) {
    $user_id = $_SESSION["user_id"];
    $name = $_SESSION["user_name"];
?>
<!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="image/icon" href="https://beetlemediagroup.com/wp-content/uploads/2023/07/cropped-fav-icon.png">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>::TUTORIALS::</title>
        <link rel="stylesheet" href="css/custom.css">
        <link rel="stylesheet" href="css/lightbox.css">
        <link rel="stylesheet" href="css/select2.min.css">
        <link rel="stylesheet" href="css/font-awesome.css">
        <link rel="stylesheet" href="css/daterangepicker.css">
        <link rel="stylesheet" href="css/bootstrap-grid.min.css">
        <link rel="stylesheet" href="css/bootstrap-reboot.min.css">

    </head>

    <body>
        <div class="vertical-nav collapsed" id="sidebar">
            <div class="py-4 px-3">
                <div class="media d-flex align-items-center">
                    <div class="media-body">
                        <img src="images/bmg_logo.jpg" class="logo rounded-circle" />
                    </div>
                </div>
            </div>

            <ul class="nav mb-0">
                <li class="nav-item">
                    <a href="admin_dashboard.php" class="nav-link">
                        <i class="fa fa-th-large fa-fw"></i><span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item active">
                    <a href="admin_tutorial_page.php" class="nav-link">
                        <i class="fa fa-info-circle"></i><span>Tutorials</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_project_page.php" class="nav-link">
                        <i class="fa fa-cubes fa-fw"></i><span>Projects</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_reports_page.php" class="nav-link">
                        <i class="fa fa-file-text-o fa-fw"></i><span>Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_attendance_page.php" class="nav-link">
                        <i class="fa fa-clock-o fa-fw"></i><span>Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_performance_page.php" class="nav-link">
                        <i class="fa fa-book"></i><span>Performance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_leaves_page.php" class="nav-link">
                        <i class="fa fa-sticky-note-o fa-fw"></i><span>Leaves</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="admin_members_page.php" class="nav-link">
                        <i class="fa fa-users"></i><span>Team Members</span>
                    </a>
                </li>
            </ul>
            <div class="nav-item">
                <a href="admin_settings_page.php" class="nav-link">
                    <i class="fa fa-cog fa-fw"></i><span>Settings</span>
                </a>
            </div>
        </div>
        <div id="content--wrapper" class="collapsed">
        <div class="page--content">
        <div class="new--project--page projects--grid dashboard--page">
        <div class="projects--list">
        <div class="project--filters custom-shadow mb-3">
            <h4 class="page--title">
                TUTORIALS
            </h4>
        </div>
        <div class="new-accordion-row mt-2 p-2 shadow">
        <div class="accordion accordion-flush" id="accordionFlushExample">
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
        Understand the Project Requirements
      </button>
    </h2>
    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <ul>
            <li>Properly read all project requirements, including documents, files, specifications and guidelines provided by the client or managers. Take your time to understand each aspect thoroughly.</li>
            <li>Make sure to understand the requirements thoroughly from the very beginning to avoid the need for reworking on the project again and causing delay in work submission.</li>
            <li>If you encounter any challenges or problems, always keep in mind to communicate promptly with project managers or colleagues and seek assistance. Clear communication can help address misunderstandings and prevent delays in project submission.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
        Punctuality
      </button>
    </h2>
    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
         <ul>
        <li>Aim to arrive 5 minutes early to prepare for the day ahead and minimize disruptions.</li>
        <li>Meeting deadlines is crucial for project success and client satisfaction. Prioritize tasks effectively and communicate any potential delays in advance to avoid any problems or delay in overall work.</li>
        <li>Allocate time efficiently to tasks based on their importance and urgency. You can utilize tools such as calendars and task lists to organize priorities and maintain focus throughout the day.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
        Quality of Work and Creativity
      </button>
    </h2>
    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <ul>
        <li>Your work should demonstrate originality and creativity. Avoid simply copying and pasting from external sources. Instead, draw inspiration from various resources and incorporate your unique ideas to deliver exceptional outcomes.</li>
        <li>Commit 100% effort to every task and project assigned to you. Whether its client work or internal projects, strive for excellence in every aspect. Pay close attention to details to ensure accuracy and precision in your work. From grammar and formatting to designing elements and functionality, every aspect contributes to the overall quality.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
        Testing
      </button>
    </h2>
    <div id="flush-collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
            <ul>
            <li>You should know that you are solely responsible for the quality of your work. Make your mind-set in such a way that you are your own tester & there is no one else who will test your work & tell the mistakes.</li>
            <li>Commit to testing your work carefully, aiming for a minimum of 5-10 rounds of testing per completed task.</li>
            <li>Before delivering the work to someone you are fully sure that you have completed everything according to the requirements & confident that your program or work is working well with different platforms/browsers & plugins.</li>
            </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseFive" aria-expanded="false" aria-controls="flush-collapseFive">
        Time Consuming
      </button>
    </h2>
    <div id="flush-collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <ul>
        <li>Be realistic when estimating the time required for tasks. Avoid underestimating or overestimating the time needed.</li>
        <li>Consider factors such as other client work that may arise or other task given by supervisor or any obstacles that may arise and estimate your time wisely.</li>
        <li>Identify and prioritize tasks based on urgency and importance. Give more time and importance to high-priority tasks and deadlines. Adjust your schedule accordingly to focus on critical tasks first.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSix" aria-expanded="false" aria-controls="flush-collapseSix">
        Reporting
      </button>
    </h2>
    <div id="flush-collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <ul>
        <li>Every employee is required to submit a daily report by the end of the day. Failure to submit a daily report will be considered as not fulfilling the day's work responsibilities.</li>
        <li>Reports should be formatted professionally and clearly. Clearly explain the progress made on tasks or projects for the day.</li>
        <li>Client Reporting: It is the responsibility of each employee to ensure that clients receive timely and comprehensive reports.If another team member is responsible for client reporting, provide them with all necessary information to compile a thorough report.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseSeven" aria-expanded="false" aria-controls="flush-collapseSeven">
        Responsibility
      </button>
    </h2>
    <div id="flush-collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <ul>
        <li>Each project or task you undertake is yours to manage from start to finish. This means taking initiative, making decisions and seeing it through to completion.</li>
        <li>Effective communication is very important. Whether it's with clients, team members or managers, be prompt and clear in your responses. Be proactive and always communicate on the spot whenever in doubt because at the end of the day you will be responsible if the task is not completed and no one else.</li>
        <li>While we respect your personal time, there may be instances where your attention is required outside of regular working hours. Be prepared to address urgent matters or respond to queries in a timely manner.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseEight" aria-expanded="false" aria-controls="flush-collapseEight">
        Workplace Etiquette
      </button>
    </h2>
    <div id="flush-collapseEight" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">
        <ul>
        <li>We do not tolerate any form of harassment, bullying, or discrimination in the workplace. Report any incidents of misconduct promptly to HR or your supervisor for appropriate action. We have Zero Tolerance for Misbehaviour or Bullying.</li>
        <li>Communicate openly and transparently with your colleagues and supervisors. Resolve conflicts or disagreements respectfully and constructively, seeking common ground whenever possible.Use appropriate language and tone in all communications.</li>
        <li>Present yourself in a professional manner by adhering to the company's dress code.</li>
        <li>Respond promptly to emails, messages, and calls, including on Skype, to ensure smooth and efficient communication within the team.</li>
        </ul>
      </div>
    </div>
  </div>


</div>
        </div>
        </div>
        </div>
        </div>

        <script src="js/popper.js"></script>
        <script src="js/lightbox.js"></script>
        <script src="js/select-js.js"></script>
        <script src="js/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<?php
} else {
    header('location: index.php');
} 
$conn->close();
?>
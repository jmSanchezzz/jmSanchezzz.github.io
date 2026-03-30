<!DOCTYPE html>
<html lang="en">
<head>
    <title>John Marc Sanchez | CS & Cybersecurity Portfolio</title>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

    <style>
        body {
            position: relative; 
            padding-top: 50px; /* Offset for fixed navbar */
        }
        section {
            padding-top: 60px;
            padding-bottom: 30px;
            min-height: 100vh; /* Make each section fill the screen for ScrollSpy effect */
        }
        
        /* Modern Jumbotron Styling */
        .jumbotron-modern {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #f8fafc;
            padding-top: 100px;
            padding-bottom: 100px;
            margin-bottom: 0;
            border-bottom: 4px solid #FF5733; 
        }
        .jumbotron-modern h1 {
            font-weight: 700;
            margin-bottom: 20px;
        }
        .jumbotron-modern .lead {
            color: #cbd5e1;
            font-size: 24px;
        }

        /* Terminal Styling */
        .terminal-panel { 
            background-color: #0a0f18; 
            border: 1px solid #334155; 
            border-radius: 8px; 
            box-shadow: 0 15px 25px rgba(0,0,0,0.5); 
            text-align: left;
        }
        .terminal-header { 
            background-color: #1e293b !important; 
            border-bottom: 1px solid #334155 !important; 
            padding: 8px 15px !important; 
            border-top-left-radius: 7px;
            border-top-right-radius: 7px;
        }
        .terminal-body { 
            color: #22c55e; 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 15px; 
            padding: 25px; 
        }
        .blinking-cursor { animation: blinker 1s linear infinite; }
        @keyframes blinker { 50% { opacity: 0; } }

        .cert-table a { color: #337ab7; text-decoration: none; }
        .cert-table a:hover { text-decoration: underline; }
        .margin-badge { margin: 5px; }
        footer {
            background-color: #f8f8f8;
            padding: 25px;
            border-top: 1px solid #e7e7e7;
        }
        .modal-content { border-radius: 6px; }
        .modal-header.bg-success { border-top-left-radius: 6px; border-top-right-radius: 6px; }
    </style>
</head>

<body data-spy="scroll" data-target="#myNavbar" data-offset="50">

    <nav class="navbar navbar-inverse navbar-fixed-top" id="myNavbar">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#topNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#home"><span class="glyphicon glyphicon-user"></span> JMS</a>
            </div>
            <div class="collapse navbar-collapse" id="topNavbar">
                <ul class="nav navbar-nav navbar-right">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#certifications">Certifications</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="jumbotron-modern">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-md-6 text-center">
                    
                    <div style="margin-bottom: 35px;">
                        <img src="pics\profile.png" class="img-responsive img-circle" alt="John Marc Sanchez Profile Image" style="max-height: 350px; margin: 0 auto; box-shadow: 0 15px 35px rgba(0,0,0,0.4);">
                    </div>

                    <div class="btn-group" role="group">
                        <a href="#projects" class="btn btn-primary" style="font-size: 20px; padding: 15px 30px;"><span class="glyphicon glyphicon-folder-open"></span> View My Work</a>
                        <a href="#contact" class="btn btn-default" style="font-size: 20px; padding: 15px 30px;"><span class="glyphicon glyphicon-send"></span> Let's Connect</a>
                    </div>
                    
                </div>

                <div class="col-md-5 col-md-offset-1 hidden-xs hidden-sm">
                    <div class="panel panel-default terminal-panel">
                        <div class="panel-heading terminal-header">
                            <span style="color: #ef4444; font-size: 16px;">●</span> 
                            <span style="color: #eab308; font-size: 16px;">●</span> 
                            <span style="color: #22c55e; font-size: 16px;">●</span>
                            <span style="margin-left: 15px; font-family: monospace; color: #94a3b8; font-size: 13px;">guest@jms-server:~</span>
                        </div>
                        <div class="panel-body terminal-body">
                            <p style="margin-bottom: 5px;">> whoami</p>
                            <p style="color: #f8fafc; margin-bottom: 15px;">John Marc Sanchez</p>
                            
                            <p style="margin-bottom: 5px;">> get_current_status()</p>
                            <p style="color: #f8fafc; margin-bottom: 15px;">"BS Computer Science @ NEU"</p>
                            
                            <p style="margin-bottom: 5px;">> get_interests()</p>
                            <p style="color: #f8fafc; margin-bottom: 15px;">["Cybersecurity", "Web Development", "AI Automation"]</p>
                            
                            <p>> <span class="blinking-cursor">_</span></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <style>
            @media (max-width: 767px) {
                .text-center-xs { text-align: center; }
                .jumbotron-modern img.img-responsive { display: inline-block; }
            }
            .img-thumbnail-custom {
                background-color: rgba(255, 255, 255, 0.1);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
        </style>
    </section>

    <section id="about">
        <div class="container">
            <div class="page-header">
                <h2><span class="glyphicon glyphicon-book"></span> About & Education</h2>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <p class="lead">Currently pursuing my passion for technology and cybersecurity through formal education and independent learning.</p>
                    <p>I am actively building my skill set in programming, database management, and cloud infrastructures, with a strong focus on security principles.</p>
                </div>
                <div class="col-md-4">
                    <div class="well">
                        <h4><strong>BS in Computer Science</strong></h4>
                        <p>New Era University</p>
                        <p><span class="label label-info">2022 - Present</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="certifications" class="bg-light">
        <div class="container">
            <div class="page-header">
                <h2><span class="glyphicon glyphicon-certificate"></span> Professional Certifications</h2>
            </div>
            
            <div class="panel panel-default cert-table">
                <div class="panel-heading">Credentials earned through coursework and professional exams</div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>📜 Certification</th>
                                    <th>🏢 Issued by</th>
                                    <th>🔗 Link</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Basic Training on Cybersecurity and Capture-the-Flag Competition</td>
                                    <td>New Era University</td>
                                    <td><a href="https://drive.google.com/file/d/1esiw_gtfQjs6rJlP8O2v7FidecgN8Q3j/view?usp=sharing" target="_blank" class="btn btn-xs btn-default"><span class="glyphicon glyphicon-eye-open"></span> View</a></td>
                                </tr>
                                <tr>
                                    <td>SQL and Relational Databases 101</td>
                                    <td>Cognitive Class</td>
                                    <td><a href="https://courses.cognitiveclass.ai/certificates/6d85742191544dfea0dd93ca0da178bf" target="_blank" class="btn btn-xs btn-default"><span class="glyphicon glyphicon-eye-open"></span> View</a></td>
                                </tr>
                                <tr>
                                    <td>Oracle Cloud Infrastructure 2024 Certified Foundations Associate</td>
                                    <td>Oracle</td>
                                    <td><a href="https://catalog-education.oracle.com/ords/certview/sharebadge?id=C33418A20500C8FAE9EDD29DEA8B12678B64D47B7E7DC0DAAD30FB99FB9FB9A5" target="_blank" class="btn btn-xs btn-default"><span class="glyphicon glyphicon-eye-open"></span> View</a></td>
                                </tr>
                                <tr>
                                    <td>Oracle Cloud Infrastructure 2024 Data Certified Foundations Associate</td>
                                    <td>Oracle</td>
                                    <td><a href="https://catalog-education.oracle.com/ords/certview/sharebadge?id=C33418A20500C8FAE9EDD29DEA8B1267ACA641DAE680207405E659852709470B" target="_blank" class="btn btn-xs btn-default"><span class="glyphicon glyphicon-eye-open"></span> View</a></td>
                                </tr>
                                <tr>
                                    <td>Oracle Cloud Infrastructure 2024 Certified AI Foundations Associate</td>
                                    <td>Oracle</td>
                                    <td><a href="https://catalog-education.oracle.com/ords/certview/sharebadge?id=DC12648CAF1B8ABAA4CFB2E23A6EF75DD2CE9ABF72C331783BD1F204035459E0" target="_blank" class="btn btn-xs btn-default"><span class="glyphicon glyphicon-eye-open"></span> View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer text-muted">Last updated: <span id="currentDate"></span></div>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container">
            <div class="page-header">
                <h2><span class="glyphicon glyphicon-tasks"></span> Skill Set & Technologies</h2>
            </div>
            
            <div class="row">
                <div class="col-md-4 col-sm-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading"><h3 class="panel-title"><span class="glyphicon glyphicon-code"></span> Programming Languages</h3></div>
                        <div class="panel-body text-center">
                            <img src="https://img.shields.io/badge/Java-%23ED8B00.svg?style=flat&logo=java&logoColor=white" alt="Java Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/Python-%2314354C.svg?style=flat&logo=python&logoColor=white" alt="Python Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/R-%23276DC3.svg?style=flat&logo=r&logoColor=white" alt="R Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/HTML-%23E34F26.svg?style=flat&logo=html5&logoColor=white" alt="HTML Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/SQL-%2300758F.svg?style=flat&logo=postgresql&logoColor=white" alt="SQL Badge" class="margin-badge"/>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-6">
                    <div class="panel panel-success">
                        <div class="panel-heading"><h3 class="panel-title"><span class="glyphicon glyphicon-hdd"></span> Databases</h3></div>
                        <div class="panel-body text-center">
                            <img src="https://img.shields.io/badge/PostgreSQL-%23336791.svg?style=flat&logo=postgresql&logoColor=white" alt="PostgreSQL Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/MySQL-%234169E1.svg?style=flat&logo=mysql&logoColor=white" alt="MySQL Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/IBM%20DB2-%2300545E.svg?style=flat&logo=ibm&logoColor=white" alt="IBM DB2 Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/Supabase-%2300C4B3.svg?style=flat&logo=supabase&logoColor=white" alt="Supabase Badge" class="margin-badge"/> 
                        </div>
                    </div>
                </div>

                <div class="col-md-4 col-sm-12">
                    <div class="panel panel-info">
                        <div class="panel-heading"><h3 class="panel-title"><span class="glyphicon glyphicon-wrench"></span> Tools & Technologies</h3></div>
                        <div class="panel-body text-center">
                            <img src="https://img.shields.io/badge/Lucidchart-%23F88C00.svg?style=flat&logo=lucidchart&logoColor=white" alt="Lucidchart Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/Jaspersoft-%23223A66.svg?style=flat&logo=apache&logoColor=white" alt="Jaspersoft Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/Eclipse-%232C2255.svg?style=flat&logo=eclipse&logoColor=white" alt="Eclipse Badge" class="margin-badge"/> 
                            <img src="https://img.shields.io/badge/VS%20Code-%23007ACC.svg?style=flat&logo=visualstudiocode&logoColor=white" alt="VS Code Badge" class="margin-badge"/>
                            <img src="https://img.shields.io/badge/IntelliJ%20IDEA-%23000000.svg?style=flat&logo=intellijidea&logoColor=white" alt="IntelliJ IDEA Badge" class="margin-badge"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="bg-light">
        <div class="container">
            <div class="page-header">
                <h2><span class="glyphicon glyphicon-folder-open"></span> Featured Projects</h2>
            </div>
            <div class="row text-center">
                
                <div class="col-sm-6">
                    <div class="thumbnail">
                        <img src="https://via.placeholder.com/600x400.png?text=NEU+MOA+Tracker" alt="NEU MOA Tracker Dashboard">
                        <div class="caption">
                            <h3>NEU MOA Monitoring App</h3>
                            <p>A comprehensive thesis project designed to track and monitor Memorandums of Agreement for New Era University. Built with careful architecture planning and sprint-based development.</p>
                            <div class="btn-group" role="group">
                                <a href="https://github.com/jmSanchezzz/neu-moa-tracker" target="_blank" class="btn btn-primary" role="button"><span class="glyphicon glyphicon-cloud"></span> View on GitHub</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="thumbnail">
                        <img src="https://via.placeholder.com/600x400.png?text=Library+Visitor+Log" alt="Library Visitor Log Interface">
                        <div class="caption">
                            <h3>NEU Library Visitor Log</h3>
                            <p>A dedicated visitor logging application developed for my Software Engineering 2 course, designed to streamline and manage library entry records efficiently.</p>
                            <div class="btn-group" role="group">
                                <a href="https://github.com/jmSanchezzz/neu-library-visitor-log" target="_blank" class="btn btn-primary" role="button"><span class="glyphicon glyphicon-cloud"></span> View on GitHub</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <div class="page-header">
                <h2><span class="glyphicon glyphicon-send"></span> Let's Connect!</h2>
            </div>
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <div class="well well-lg">
                        <h4 class="text-center">Send me a message</h4>
                        <form id="contactForm">
                            <div class="form-group has-feedback">
                                <label for="contactName">Your Name:</label>
                                <input type="text" class="form-control" id="contactName" placeholder="Enter your full name" required>
                                <span class="glyphicon glyphicon-user form-control-feedback"></span>
                            </div>
                            <div class="form-group has-feedback">
                                <label for="contactEmail">Your Email:</label>
                                <input type="email" class="form-control" id="contactEmail" placeholder="Enter your contact email" required>
                                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                            </div>
                            <div class="form-group">
                                <label for="contactMessage">Message:</label>
                                <textarea class="form-control" id="contactMessage" rows="5" placeholder="Your message here..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success btn-block" id="submitBtn">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <p>&copy; 2024 John Marc Sanchez. All rights reserved.</p>
            <p>CS Student @ New Era University | sanchezjm76@gmail.com</p>
            
            <ul class="pager">
                <li><a href="https://github.com/jmSanchezzz" target="_blank"><span class="glyphicon glyphicon-cloud"></span> GitHub</a></li>
                <li><a href="https://www.linkedin.com" target="_blank" data-toggle="tooltip" title="Update with your real URL"><span class="glyphicon glyphicon-globe"></span> LinkedIn</a></li>
            </ul>
        </div>
    </footer>

    <div class="modal fade" id="successModal" tabindex="-1" role="dialog">
      <div class="modal-dialogModal" role="document">
        <div class="modal-content">
          <div class="modal-header bg-success text-success">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title"><strong>Success!</strong> Message Sent</h4>
          </div>
          <div class="modal-body text-center">
            <span class="glyphicon glyphicon-ok-sign text-success" style="font-size: 5em;"></span>
            <h3>Thank you, <span id="senderName"></span>!</h3>
            <p class="lead">Your message has been received.</p>
            <p>I will get back to you at <strong id="senderEmail"></strong> as soon as possible.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <script>
        $(document).ready(function(){
            // Initialize Tooltips 
            $('[data-toggle="tooltip"]').tooltip(); 

            // Initialize Modal activation via form submission 
            $("#contactForm").on('submit', function(event){
                event.preventDefault(); 

                var name = $("#contactName").val();
                var email = $("#contactEmail").val();

                $("#senderName").text(name);
                $("#senderEmail").text(email);

                $("#successModal").modal('show');
                
                $("#contactForm")[0].reset();
            });

            // Populate current date in certification footer
            var now = new Date();
            $("#currentDate").text(now.toLocaleDateString('en-US'));
        });
    </script>

</body>
</html>
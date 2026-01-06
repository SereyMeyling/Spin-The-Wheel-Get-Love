<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Profile About Info</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="http://netdna.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add styles.css -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
<div class="container">
    <div id="content" class="content p-0">
        <div class="profile-header">
            <div class="profile-header-cover"></div>
            <div class="profile-header-content">
                <div class="profile-header-img">
                    <img src="images/profile-image.png" alt="My Profile Photo" />
                </div>

                <div class="profile-header-info">
                    <h4 class="m-t-sm text-white">Chhiv Serey Meyling</h4>
                    <br>
                    <p class="m-b-sm text-blue">Frontend Developer</p>
                    <a href="#" class="btn btn-xs btn-primary mb-3">Edit Profile</a>
                </div>
            </div>

            <ul class="profile-header-tab nav nav-tabs">
                <li class="nav-item"><a href="#profile-post" class="nav-link" data-toggle="tab">POSTS</a></li>
                <li class="nav-item"><a href="#profile-about" class="nav-link active show" data-toggle="tab">ABOUT</a></li>
                <li class="nav-item"><a href="#profile-photos" class="nav-link" data-toggle="tab">PHOTOS</a></li>
                <li class="nav-item"><a href="#profile-videos" class="nav-link" data-toggle="tab">VIDEOS</a></li>
                <li class="nav-item"><a href="#profile-friends" class="nav-link" data-toggle="tab">FRIENDS</a></li>
            </ul>
        </div>

        <div class="profile-container">
            <div class="row row-space-20">
                <div class="col-md-8">
                    <div class="tab-content p-0">
                        <div class="tab-pane active show" id="profile-about">
                            {{-- WORK AND EDUCATION --}}
                            <table class="table table-profile">
                                <thead>
                                    <tr>
                                        <th colspan="2">WORK AND EDUCATION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="field">Work</td>
                                        <td class="value">
                                            <div class="m-b-5">
                                                <b>Internship In University IN PP IT (2025-2026)</b>
                                                <span class="text-muted">Laravel</span>
                                            </div>
                                            <div>
                                                <b>Front-End IT (2024-2025)</b>
                                                <span class="text-muted">Laravel Developer</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Education</td>
                                        <td class="value">
                                            <div class="m-b-5">
                                                <b>University RUPP (2024)</b>
                                                <br>
                                                <span class="text-muted">Royal University of Phnom Penh</span>
                                            </div>
                                            <div class="m-b-5">
                                                <b>University BBU (2024)</b>
                                                 <br>
                                                <span class="text-muted">Build Bright University</span>
                                            </div>
                                            <div>
                                                <b>High School (2023)</b><br />
                                                <span class="text-muted">Toul Prasat Sensok</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Skills</td>
                                        <td class="value">
                                            PHP, HTML5, CSS, jQuery, MYSQL, Laravel, Bootstrap, Angular JS,Python, Asp.net,Java,Korean,English
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-profile">
                                <thead>
                                    <tr>
                                        <th colspan="2">CONTACT INFORMATION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="field">Mobile Phones</td>
                                        <td class="value">
                                            +885 0719899290
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Email</td>
                                        <td class="value">
                                            sereymeyling@gmail.com
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Facebook</td>
                                        <td class="value">
                                           https://www.facebook.com/share/1Z46Jx9jkN
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Website</td>
                                        <td class="value">
                                           Coming Soon...
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Address</td>
                                        <td class="value">

                                            Phnom Penh
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            {{-- BASIC INFORMATION --}}
                            <table class="table table-profile">
                                <thead>
                                    <tr>
                                        <th colspan="2">BASIC INFORMATION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="field">Birth of Date</td>
                                        <td class="value">
                                            November 24, 2005
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Gender</td>
                                        <td class="value">
                                            Female
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Facebook</td>
                                        <td class="value">
                                           https://www.facebook.com/share/1Z46Jx9jkN
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="field">Website</td>
                                        <td class="value">
                                             Coming Soon...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{-- PERSONAL INFORMATION --}}
                <div class="col-md-4 hidden-xs hidden-sm">
                    <ul class="profile-info-list">
                        <li class="title">PERSONAL INFORMATION</li>
                        <li>
                            <div class="field">Occupation:</div>
                            <div class="value">Laravel Developer</div>
                        </li>
                        <li>
                            <div class="field">Skills:</div>
                            <div class="value">PHP, HTML5, CSS, jQuery, MYSQL, Laravel, Bootstrap, Angular JS, Asp.net,Java,Python,Korean,English</div>
                        </li>
                        <li>
                            <div class="field">Birth of Date:</div>
                            <div class="value">2005/11/24</div>
                        </li>
                        <li>
                            <div class="field">Country:</div>
                            <div class="value">Cambodia</div>
                        </li>
                        <li>
                            <div class="field">Address:</div>
                            <div class="value">
                                <br />

                                Phnom Penh
                            </div>
                        </li>
                        <li>
                            <div class="field">Phone No.:</div>
                            <div class="value">
                                (+885) 71 98 99 290
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="http://code.jquery.com/jquery-1.10.2.min.js"></script>
<script src="http://netdna.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

</body>
</html>

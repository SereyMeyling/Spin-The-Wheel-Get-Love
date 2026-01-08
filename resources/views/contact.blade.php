@extends('layouts.app')

@section('title', 'Spin the Wheel - Get Love')

@section('content')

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

@endsection

@section('styles')
<style>
body {
    background: #f4f6f9;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Profile Header */
.profile-header {
    background: #fff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.profile-header-cover {
    height: 200px;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.profile-header-content {
    display: flex;
    align-items: center;
    padding: 20px;
    margin-top: -80px;
}

/* Profile Image */
.profile-header-img img {
    width: 120px;
    height: 190px;
    border-radius: 50%;
    border: 5px solid #fff;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    background: #fff;
}

/* Profile Info */
.profile-header-info {
    margin-left: 20px;
}

.profile-header-info h4 {
    font-weight: 700;
    font-size: 24px;
}

.profile-header-info p {
    color: #6c757d;
    margin-bottom: 10px;
}

/* Tabs */
.profile-header-tab {
    padding: 0 20px;
    background: #fff;
}

.profile-header-tab .nav-link {
    color: #555;
    font-weight: 600;
}

.profile-header-tab .nav-link.active {
    color: #667eea;
    border-bottom: 3px solid #667eea;
}

/* Tables */
.table-profile {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.table-profile thead th {
    background: #667eea;
    color: #fff;
    font-size: 14px;
    letter-spacing: 1px;
}

.table-profile td {
    padding: 15px;
    vertical-align: top;
}

.table-profile .field {
    width: 30%;
    font-weight: 600;
    color: #333;
}

/* Right Info Card */
.profile-info-list {
    background: #fff;
    border-radius: 15px;
    padding: 20px;
    list-style: none;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.profile-info-list li {
    margin-bottom: 15px;
}

.profile-info-list .title {
    font-weight: 700;
    font-size: 16px;
    color: #667eea;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

.profile-info-list .field {
    font-weight: 600;
    color: #444;
}

.profile-info-list .value {
    color: #6c757d;
}

/* Buttons */
.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 20px;
    padding: 6px 18px;
}

.btn-primary:hover {
    opacity: 0.9;
}
</style>
@endsection

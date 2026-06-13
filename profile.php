<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile | SocialMedia</title>
    <link rel="stylesheet" href="/dashboard/socialmedia/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #fdfdfe !important;
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            position: relative;
            min-height: 100vh;
            overflow-x: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top: 22%;
            right: 12%;
            width: 200px;
            height: 200px;
            background: linear-gradient(135deg, rgba(204,35,102,0.06) 0%, rgba(220,39,67,0.03) 100%);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            z-index: -1;
        }
        body::after {
            content: '';
            position: absolute;
            bottom: 10%;
            left: 15%;
            width: 280px;
            height: 280px;
            background: rgba(240,148,51,0.04);
            border-radius: 50%;
            z-index: -1;
        }
        body.dark-mode {
            background: #121212 !important;
        }
        .main-wrapper {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            margin: 20px auto;
            max-width: 800px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            box-sizing: border-box;
        }
        .custom-profile-card {
            background: rgba(255, 255, 255, 0.45);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border-radius: 28px;
            padding: 40px 50px;
            box-shadow: 0 30px 70px rgba(220, 39, 67, 0.04), 0 10px 30px rgba(0,0,0,0.01);
            border: 1px solid rgba(255,255,255,0.7);
            margin-top: 10px;
            margin-bottom: 30px;
            box-sizing: border-box;
        }
        .profile-pic-gradient-ring {
            width: 145px;
            height: 145px;
            border-radius: 50%;
            background: linear-gradient(45deg, #2b75ff, #e6683c, #cc2366, #bc1888);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(204, 35, 102, 0.15);
        }
        .grid-post-item {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            box-shadow: 0 15px 35px rgba(204, 35, 102, 0.06);
            border: 1px solid rgba(255,255,255,0.6);
        }
        .grid-post-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(204, 35, 102, 0.2);
        }
        .nav-tab-btn {
            background: none;
            border: none;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            cursor: pointer;
            color: #8e8e8e;
            position: relative;
        }
        .nav-tab-btn.active {
            color: #7b2cbf;
        }
        .nav-tab-btn.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 20px;
            right: 20px;
            height: 3px;
            background: linear-gradient(90deg, #7b2cbf, #cc2366);
            border-radius: 2px;
        }
        .brand-logo-text {
            font-size: 26px;
            font-weight: bold;
            font-style: italic;
            color: #240046;
            margin: 0;
            cursor: pointer;
            font-family: sans-serif;
        }
    </style>
</head>
<body>

    <nav class="navbar-custom">
        <h1 class="brand-logo-text" onclick="window.location.replace('/dashboard/socialmedia/index.html')">SocialMedia</h1>
        <div style="display: flex; align-items: center; gap: 20px;">
            <button onclick="toggleDarkMode()" style="cursor:pointer; background:none; border:none; font-size:18px;">🌙</button>
            <button onclick="window.location.replace('/dashboard/socialmedia/index.html')" style="text-decoration: none; color: #7b2cbf; font-weight: 600; font-size: 14px; border: 1.5px solid #e0aaff; background: rgba(255,255,255,0.8); padding: 6px 20px; border-radius: 16px; cursor: pointer; transition: all 0.2s ease;">Home</button>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="custom-profile-card">
            <div style="display: flex; align-items: center; gap: 50px;">
                <div class="profile-pic-gradient-ring">
                    <div class="profile-pic-inner" style="width: 137px; height: 137px; border-radius: 50%; background: #f0f2f5; border: 4px solid white; box-sizing: border-box;"></div>
                </div>
                
                <div class="profile-info" style="flex: 1;">
                    <h2 id="profileUsername" style="font-size: 28px; font-weight: 700; margin: 0 0 10px 0; color: #1a1a1a; letter-spacing: -0.5px;">Loading...</h2>
                    
                    <div class="stats" style="display: flex; gap: 25px; margin-bottom: 15px; color: #4a4a4a; font-size: 14px;">
                        <p style="margin:0;"><b id="totalPostCount" style="color:#000;">0</b> posts</p>
                        <p style="margin:0;"><b id="followerCountDisplay" style="color:#000;">10</b> followers</p>
                        <p style="margin:0;"><b>5</b> following</p>
                    </div>
                    
                    <p id="profileBio" style="font-size: 14px; color: #555; margin: 0 0 20px 0; font-weight: 500;">Full Stack Developer | CodeAlpha Intern</p>
                    
                    <div style="display: flex; gap: 10px;">
                        <button id="followBtn" onclick="toggleFollow()" style="padding: 8px 24px; border-radius: 10px; font-weight: 600; font-size: 13px; cursor: pointer; border: none; background: linear-gradient(45deg, #7b2cbf, #cc2366); color: white; box-shadow: 0 4px 15px rgba(123, 44, 191, 0.2); transition: all 0.2s;">Follow</button>
                        <button id="editProfileBtn" onclick="openEditModal()" style="padding: 7px 22px; border-radius: 10px; font-weight: 600; font-size: 13px; border: 1px solid #dcdcdc; background: white; color: #444; cursor: pointer; transition: all 0.2s;">Edit Profile</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="display: flex; justify-content: center; border-bottom: 1px solid rgba(0,0,0,0.04); margin-bottom: 20px; padding-bottom: 2px;">
            <button class="nav-tab-btn active">Posts</button>
            <button class="nav-tab-btn" style="margin-left: 15px;">Tagged</button>
        </div>
        
        <div id="userPosts" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px;"></div>
    </div>

    <div id="postModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center; backdrop-filter: blur(5px);">
        <span onclick="closeModal()" style="color:white; font-size:40px; position:absolute; top:20px; right:30px; cursor:pointer;">&times;</span>
        <img id="modalImg" src="" style="max-width:80%; max-height:80%; border-radius:12px;">
    </div>

    <div id="editProfileModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center; backdrop-filter: blur(3px);">
        <div style="background: white; padding: 30px; border-radius: 20px; width: 90%; max-width: 400px; color: black; position: relative; box-shadow: 0px 15px 40px rgba(0,0,0,0.15);">
            <span onclick="closeEditModal()" style="position: absolute; top: 12px; right: 20px; font-size: 28px; cursor: pointer; color: #999;">&times;</span>
            <h3 style="margin-top: 0; margin-bottom: 20px; font-size: 18px; font-weight: 700;">Edit Profile</h3>
            <form id="editProfileForm" style="display: flex; flex-direction: column; gap: 15px;">
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <label style="font-weight: 600; font-size: 13px; color: #444;">Bio / Status</label>
                    <input type="text" id="newBioInput" style="padding: 11px; border: 1px solid #dbdbdb; border-radius: 8px; font-size: 14px; outline: none; background: #fafafa;" required>
                </div>
                <button type="submit" style="background: linear-gradient(45deg, #7b2cbf, #cc2366); color: white; padding: 12px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; font-size: 14px;">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
    const urlParams = new URLSearchParams(window.location.search);
    let currentProfileUser = urlParams.get('user');
    
    if (!currentProfileUser) {
        currentProfileUser = localStorage.getItem('instaclone_username');
    }
    
    if (currentProfileUser) {
        document.getElementById('profileUsername').innerText = currentProfileUser.trim();
    }

    const savedBio = localStorage.getItem('bio_' + currentProfileUser);
    if (savedBio) {
        document.getElementById('profileBio').innerText = savedBio;
    } else {
        document.getElementById('profileBio').innerText = "Full Stack Developer | CodeAlpha Intern";
    }

    function toggleFollow() {
        const btn = document.getElementById('followBtn');
        let followersList = JSON.parse(localStorage.getItem('followers_' + currentProfileUser)) || [];
        const loggedInUser = localStorage.getItem('instaclone_username');

        if (btn.innerText === "Follow") {
            btn.innerText = "Following";
            btn.style.background = "#dbdbdb";
            btn.style.color = "black";
            btn.style.border = "1px solid #dbdbdb";
            btn.style.boxShadow = "none";
            
            if (!followersList.includes(loggedInUser)) {
                followersList.push(loggedInUser);
            }
        } else {
            btn.innerText = "Follow";
            btn.style.background = "linear-gradient(45deg, #7b2cbf, #cc2366)";
            btn.style.color = "white";
            btn.style.border = "none";
            btn.style.boxShadow = "0 4px 15px rgba(123, 44, 191, 0.2)";
            
            followersList = followersList.filter(user => user !== loggedInUser);
        }
        
        localStorage.setItem('followers_' + currentProfileUser, JSON.stringify(followersList));
        document.getElementById('followerCountDisplay').innerText = 10 + followersList.length;
    }

    function openEditModal() {
        const currentBio = document.getElementById('profileBio').innerText;
        document.getElementById('newBioInput').value = currentBio;
        document.getElementById('editProfileModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editProfileModal').style.display = 'none';
    }

    document.getElementById('editProfileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const updatedBio = document.getElementById('newBioInput').value;
        document.getElementById('profileBio').innerText = updatedBio;
        localStorage.setItem('bio_' + currentProfileUser, updatedBio);
        closeEditModal();
    });

    document.addEventListener('DOMContentLoaded', () => {
        const followersList = JSON.parse(localStorage.getItem('followers_' + currentProfileUser)) || [];
        const loggedInUser = localStorage.getItem('instaclone_username');
        const btn = document.getElementById('followBtn');
        
        if (btn) {
            if (followersList.includes(loggedInUser)) {
                btn.innerText = "Following";
                btn.style.background = "#dbdbdb";
                btn.style.color = "black";
                btn.style.border = "1px solid #dbdbdb";
                btn.style.boxShadow = "none";
            } else {
                btn.innerText = "Follow";
                btn.style.background = "linear-gradient(45deg, #7b2cbf, #cc2366)";
                btn.style.color = "white";
                btn.style.border = "none";
                btn.style.boxShadow = "0 4px 15px rgba(123, 44, 191, 0.2)";
            }
        }
        
        const followerCountDisplay = document.getElementById('followerCountDisplay');
        if (followerCountDisplay) {
            followerCountDisplay.innerText = 10 + followersList.length;
        }

        setTimeout(() => {
            const images = document.querySelectorAll('#userPosts img');
            images.forEach(img => {
                img.removeAttribute('style');
                img.classList.add('grid-post-item');
            });
        }, 600);
    });
    </script>
    <script src="/dashboard/socialmedia/js/app.js"></script>
</body>
</html>
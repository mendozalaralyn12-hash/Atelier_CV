<!DOCTYPE html>
<html lang="en">
<head>
    <title><?= htmlspecialchars($data['name']) ?> — Atelier CV</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *{margin:0;padding:0;box-sizing:border-box;}

        :root{
            --bg:#f5f3ef;
            --card:#ffffff;
            --soft:#e8e4dd;
            --text:#2b2b2b;
            --muted:#7a766f;
            --gold:#c6a96b;
            --gold-soft:#e6dcc6;
        }

        body{
            font-family:'Inter',sans-serif;
            background:var(--bg);
            color:var(--text);
        }

        /* TOPBAR */
        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:20px 50px;
            border-bottom:1px solid var(--soft);
            background:#fff;
        }

        .logo{
            font-family:'Playfair Display',serif;
            font-size:18px;
            letter-spacing:.08em;
        }

        .logo span{color:var(--gold);}

        .actions a, .actions button{
            font-size:12px;
            color:var(--muted);
            border:1px solid var(--soft);
            background:none;
            padding:6px 14px;
            cursor:pointer;
            text-decoration:none;
        }

        .actions button:hover, .actions a:hover{
            border-color:var(--gold);
            color:var(--gold);
        }

        /* PAGE */
        .page{
            max-width:950px;
            margin:50px auto;
            padding:20px;
        }

        .resume{
            display:flex;
            background:var(--card);
            border:1px solid var(--soft);
        }

        /* LEFT */
        .left{
            width:260px;
            padding:30px;
            background:var(--bg);
            border-right:1px solid var(--soft);
        }

        .photo, .initials{
            width:100px;
            height:100px;
            margin:0 auto 20px;
            border-radius:50%;
            border:2px solid var(--gold);
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'Playfair Display';
            font-size:20px;
            color:var(--gold);
        }

        .photo img{
            width:100%;
            height:100%;
            object-fit:cover;
            border-radius:50%;
        }

        .name{
            text-align:center;
            font-family:'Playfair Display';
            font-size:18px;
            margin-bottom:4px;
        }

        .role{
            text-align:center;
            font-size:11px;
            letter-spacing:.2em;
            color:var(--muted);
            margin-bottom:20px;
            text-transform:uppercase;
        }

        .section-title{
            font-size:11px;
            letter-spacing:.25em;
            color:var(--gold);
            margin-top:20px;
            margin-bottom:10px;
            text-transform:uppercase;
            border-bottom:1px solid var(--soft);
            padding-bottom:6px;
        }

        .item{
            font-size:13px;
            color:var(--muted);
            margin-bottom:6px;
        }

        /* RIGHT */
        .right{
            flex:1;
            padding:40px;
        }

        .big-name{
            font-family:'Playfair Display';
            font-size:34px;
            margin-bottom:6px;
        }

        .sub{
            font-size:13px;
            color:var(--muted);
            margin-bottom:25px;
        }

        .block{
            margin-bottom:20px;
        }

        .exp-title{
            font-size:15px;
            color:var(--gold);
            font-weight:500;
        }

        .exp-company{
            font-size:13px;
            color:var(--text);
        }

        .exp-date{
            font-size:11px;
            color:var(--muted);
        }

        .exp-desc{
            font-size:13px;
            margin-top:6px;
            line-height:1.6;
            color:var(--muted);
        }

        .skills span{
            display:inline-block;
            border:1px solid var(--soft);
            padding:6px 12px;
            margin:4px;
            font-size:12px;
        }

        /* PRINT */
        @media print{
            .topbar{display:none;}
            body{background:white;}
        }

        /* MOBILE */
        @media(max-width:700px){
            .resume{flex-direction:column;}
            .left{width:100%;border-right:none;border-bottom:1px solid var(--soft);}
        }

    </style>
</head>

<body>

<div class="topbar">
    <div class="logo">Atelier <span>CV</span></div>
    <div class="actions">
        <a href="../index.php">Edit</a>
        <button onclick="window.print()">Export PDF</button>
    </div>
</div>

<div class="page">
<div class="resume">

<!-- LEFT -->
<div class="left">

<?php if (!empty($data['photo_web'])): ?>
    <div class="photo">
        <img src="<?= htmlspecialchars($data['photo_web']) ?>">
    </div>
<?php else:
    $words = explode(' ', $data['name']);
    $initials = strtoupper(substr($words[0],0,1) . substr(end($words),0,1));
?>
    <div class="initials"><?= $initials ?></div>
<?php endif; ?>

<div class="name"><?= htmlspecialchars($data['name']) ?></div>
<div class="role"><?= htmlspecialchars($data['jobtitle'] ?? '') ?></div>

<div class="section-title">Contact</div>
<div class="item"><?= htmlspecialchars($data['email'] ?? '') ?></div>
<div class="item"><?= htmlspecialchars($data['phone'] ?? '') ?></div>
<div class="item"><?= htmlspecialchars($data['location'] ?? '') ?></div>

<?php if (!empty($data['education'])): ?>
<div class="section-title">Education</div>
<div class="item"><?= nl2br(htmlspecialchars($data['education'])) ?></div>
<?php endif; ?>

</div>

<!-- RIGHT -->
<div class="right">

<div class="big-name"><?= htmlspecialchars($data['name']) ?></div>
<div class="sub">
<?= htmlspecialchars(($data['jobtitle'] ?? '') . ' • ' . ($data['location'] ?? '')) ?>
</div>

<?php if (!empty($data['experiences'])): ?>
<div class="section-title">Experience</div>

<?php foreach ($data['experiences'] as $exp): ?>
<div class="block">
    <div class="exp-title"><?= htmlspecialchars($exp['title']) ?></div>
    <div class="exp-company"><?= htmlspecialchars($exp['company']) ?></div>
    <div class="exp-date"><?= htmlspecialchars($exp['date']) ?></div>
    <div class="exp-desc"><?= nl2br(htmlspecialchars($exp['desc'])) ?></div>
</div>
<?php endforeach; ?>

<?php endif; ?>

<?php if (!empty($data['skills'])): ?>
<div class="section-title">Skills</div>
<div class="skills">
<?php foreach (explode(',', $data['skills']) as $skill): ?>
    <span><?= htmlspecialchars(trim($skill)) ?></span>
<?php endforeach; ?>
</div>
<?php endif; ?>

</div>

</div>
</div>

</body>
</html>
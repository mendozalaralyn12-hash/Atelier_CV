<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Atelier CV — Personal Dossier</title>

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
    --gold-soft:#f2ede4;
  }

  body{
    font-family:'Inter',sans-serif;
    background:var(--bg);
    color:var(--text);
  }

  /* HEADER */
  .topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:28px 64px;
    border-bottom:1px solid var(--soft);
  }

  .logo{
    font-family:'Playfair Display',serif;
    font-size:22px;
    letter-spacing:.06em;
  }

  .logo span{ color:var(--gold); }

  .tagline{
    font-size:11px;
    color:var(--muted);
    letter-spacing:.25em;
    text-transform:uppercase;
  }

  /* MAIN */
  .page{
    max-width:920px;
    margin:60px auto;
    padding:0 24px;
  }

  .form-card{
    background:var(--card);
    padding:48px;
    border:1px solid var(--soft);
  }

  /* TITLE */
  .form-header{
    margin-bottom:42px;
  }

  .form-header h1{
    font-family:'Playfair Display',serif;
    font-size:34px;
    font-weight:600;
  }

  .form-header p{
    color:var(--muted);
    margin-top:10px;
    font-size:14px;
  }

  /* SECTION */
  .section{
    margin-bottom:36px;
  }

  .section h3{
    font-size:11px;
    letter-spacing:.28em;
    color:var(--gold);
    margin-bottom:18px;
    text-transform:uppercase;
  }

  /* GRID */
  .grid-2, .grid-3{
    display:grid;
    gap:18px;
  }

  .grid-2{grid-template-columns:1fr 1fr;}
  .grid-3{grid-template-columns:1fr 1fr 1fr;}

  /* FIELD */
  .field{
    display:flex;
    flex-direction:column;
    gap:8px;
  }

  /* LABEL */
  label{
    font-size:10px;
    color:var(--muted);
    letter-spacing:.15em;
    text-transform:uppercase;
  }

  /* INPUTS */
  input, textarea{
    width:100%;
    height:44px;
    padding:0 14px;
    border:1px solid var(--soft);
    background:#fff;
    font-size:14px;
    font-family:'Inter',sans-serif;
    transition:.2s ease;
  }

  /* TEXTAREA FIX */
  textarea{
    height:auto;
    min-height:110px;
    padding:14px;
    resize:vertical;
    line-height:1.5;
  }

  input:focus, textarea:focus{
    outline:none;
    border-color:var(--gold);
  }

  /* EXPERIENCE */
  .exp-entry{
    border:1px solid var(--soft);
    margin-bottom:14px;
  }

  .exp-head{
    padding:12px 16px;
    background:var(--gold-soft);
    display:flex;
    justify-content:space-between;
    align-items:center;
    cursor:pointer;
    font-size:13px;
    font-weight:500;
  }

  .exp-body{
    padding:18px;
  }

  /* BUTTONS */
  .add-btn{
    margin-top:14px;
    height:44px;
    width:100%;
    border:1px dashed var(--gold);
    background:none;
    cursor:pointer;
    color:var(--gold);
    font-size:12px;
    letter-spacing:.15em;
    transition:.2s;
  }

  .add-btn:hover{
    background:var(--gold-soft);
  }

  /* SUBMIT */
  .submit{
    margin-top:40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
  }

  .submit span{
    font-size:12px;
    color:var(--muted);
  }

  /* FIXED BUTTON SIZE */
  .submit button{
    height:48px;
    min-width:180px;
    padding:0 28px;
    background:var(--gold);
    color:white;
    border:none;
    cursor:pointer;
    font-size:12px;
    letter-spacing:.2em;
    transition:.2s;
  }

  .submit button:hover{
    opacity:.9;
  }

  /* RESPONSIVE */
  @media(max-width:700px){
    .grid-2,.grid-3{grid-template-columns:1fr;}
    .topbar{padding:20px;}
    .form-card{padding:28px;}
  }
</style>
</head>

<body>

<nav class="topbar">
  <div class="logo">Atelier <span>CV</span></div>
  <div class="tagline">Personal Dossier Builder</div>
</nav>

<div class="page">
<div class="form-card">

<div class="form-header">
  <h1>Create Your Resume</h1>
  <p>A refined, modern professional profile</p>
</div>

<form action="controller/CVController.php" method="POST" enctype="multipart/form-data">

<!-- PERSONAL -->
<div class="section">
<h3>Personal Information</h3>

<div class="grid-3">
  <div class="field">
    <label>Full Name</label>
    <input type="text" name="name" required>
  </div>
  <div class="field">
    <label>Job Title</label>
    <input type="text" name="jobtitle">
  </div>
  <div class="field">
    <label>Location</label>
    <input type="text" name="location">
  </div>
</div>

<div class="grid-2" style="margin-top:18px;">
  <div class="field">
    <label>Email</label>
    <input type="email" name="email" required>
  </div>
  <div class="field">
    <label>Phone</label>
    <input type="text" name="phone" required>
  </div>
</div>
</div>

<!-- EXPERIENCE -->
<div class="section">
<h3>Experience</h3>

<div id="exp-container"></div>
<button type="button" class="add-btn" onclick="addExp()">+ Add Experience</button>
</div>

<!-- EDUCATION -->
<div class="section">
<h3>Education</h3>
<textarea name="education"></textarea>
</div>

<!-- SKILLS -->
<div class="section">
<h3>Skills</h3>
<input type="text" name="skills">
</div>

<!-- PHOTO -->
<div class="section">
<h3>Photo</h3>
<input type="file" name="photo" style="padding:10px;height:auto;">
</div>

<div class="submit">
  <span>All fields are secure</span>
  <button type="submit">Generate CV</button>
</div>

</form>

</div>
</div>

<script>
let count=0;

function addExp(){
  count++;
  let div=document.createElement("div");
  div.className="exp-entry";
  div.innerHTML=`
    <div class="exp-head" onclick="toggle(this)">
      Experience ${count}
    </div>
    <div class="exp-body">
      <div style="display:grid;gap:14px;">
        <input name="exp_title[]" placeholder="Job Title">
        <input name="exp_company[]" placeholder="Company">
        <textarea name="exp_desc[]" placeholder="Description"></textarea>
      </div>
    </div>
  `;
  document.getElementById("exp-container").appendChild(div);
}

function toggle(el){
  let body=el.nextElementSibling;
  body.style.display = body.style.display==="none" ? "block":"none";
}

addExp();
</script>

</body>
</html>
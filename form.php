<?php 
$sarlavha = "O‘zbekistonda yangi moliyaviy piramida avj oldi. Uni `organ` xodimlari targ‘ib qilmoqda";
$matn = "O‘zbekistonda XCM nomi ostida navbatdagi moliyaviy piramida avj oldi. U boshqa shu kabi moliyaviy piramidalardan farqli ravishda mehnat jamoalari, hatto ichki ishlar tizimiga ham faol kirib boryapti: xodimlar bilib-bilmasdan XCM targ‘ibotiga, demak ko‘proq odam aldanishiga “hissa” qo‘shmoqda.
XCM nima?
O‘tgan bir yilda video ko‘rish orqali pul topishni targ‘ib qilgan HNK, Whats va Aif kabi moliyaviy piramidalar to‘riga ko‘plab o‘zbekistonliklar ilindi. Hatto ushbu loyihalarga bankdan kredit olib yoki yoki biror mulkini sotib pul tikish orqali bor-budidan ayrilganlar ham bo‘ldi. XCM shakl va uslub jihatdan ana shu moliyaviy piramidalarning “ukasi”: bunda ham aldov nuqtasi videolarga like bosish va izoh yozishga asoslangan.";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <style>
        * {
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

body {
  background: #f0f2f5;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  margin: 0;
}

.form-container {
  background: #fff;
  padding: 25px 35px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  width: 100%;
  max-width: 420px;
}

.form-container h2 {
  text-align: center;
  color: #333;
  margin-bottom: 20px;
}

label {
  font-weight: 500;
  color: #555;
  margin-top: 10px;
  display: block;
}

input[type="text"],
textarea,
input[type="file"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 8px;
  margin-top: 5px;
  margin-bottom: 15px;
  font-size: 14px;
}

textarea {
  resize: none;
}

button {
  width: 100%;
  padding: 10px;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 16px;
  transition: background 0.3s;
}

button:hover {
  background: #0056b3;
}

    </style>
</head>
<body>
    <div class="form-container">
    <h2>Yangi Post Yaratish</h2>
    <form action="#" method="post">
      <label for="title">Sarlavha</label>
      <input type="text" id="title" name="title" value="<?php echo $sarlavha ?>" placeholder="Post sarlavhasini kiriting" >

      <label for="content">Post matni</label>
      <textarea id="content" name="content" rows="6" placeholder="Post matnini yozing..." >
        <?php echo $matn ?>
      </textarea>

      <label for="image">Rasm yuklash (ixtiyoriy)</label>
      <input type="file" id="image" name="image" accept="image/*">

      <button type="submit">Postni yuborish</button>
    </form>
  </div>
</body>
</html>
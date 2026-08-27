<!-- // variables -->
<?php 
    $my_Var = "A.U.R.A"; //declaracion de variable, las variables si o si inician con "$"
    $my_Var2 = 2; //php es de tipado dinamico
    $my_Var3 = True;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    <?php 
        echo "helloWorld('print')"; 
    ?>
    <main>
        <section>
            <article>
                <h1>
                    <?php 
                        echo $my_Var2; 
                    ?>
                </h1>
            </article>
        </section>
    </main>
</body>
</html>

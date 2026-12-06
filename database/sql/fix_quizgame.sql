-- Correction de la BDD Unity `quizgame`
-- Usage : mariadb -u root -p quizgame < fix_quizgame.sql

START TRANSACTION;

-- 1) Choix décalés des questions 126 à 129 (Sport)
UPDATE quiz_choices SET choice1='5', choice2='7', choice3='6', choice4='9', correct_choice=2 WHERE question_index=126;            -- Handball : 7
UPDATE quiz_choices SET choice1='Angleterre', choice2='France', choice3='Espagne', choice4='Italie', correct_choice=1 WHERE question_index=127; -- Berceau du football
UPDATE quiz_choices SET choice1='Patinage artistique', choice2='Curling', choice3='Hockey sur glace', choice4='Baseball', correct_choice=3 WHERE question_index=128; -- Crosse + palet
UPDATE quiz_choices SET choice1='Giro d''Italia', choice2='Tour de France', choice3='Vuelta', choice4='Paris-Roubaix', correct_choice=2 WHERE question_index=129; -- Course cycliste

-- 2) Synchronise quiz_questions.correct_choice sur quiz_choices (45 lignes désynchronisées)
UPDATE quiz_questions q
JOIN quiz_choices c ON c.question_index = q.id
SET q.correct_choice = c.correct_choice
WHERE q.correct_choice <> c.correct_choice OR q.correct_choice IS NULL;

-- 3) Coquille question difficile Sport
UPDATE question_difficile
SET question_difficile = 'Dans quel sport trouve-t-on l''épreuve du décathlon aux Jeux Olympiques ?'
WHERE id_theme = 4;

COMMIT;

-- Vérification : doit renvoyer 0 ligne
SELECT q.id, q.answer,
       ELT(c.correct_choice, c.choice1, c.choice2, c.choice3, c.choice4) AS bonne_reponse
FROM quiz_questions q
JOIN quiz_choices c ON c.question_index = q.id
WHERE LOWER(TRIM(q.answer)) <> LOWER(TRIM(ELT(c.correct_choice, c.choice1, c.choice2, c.choice3, c.choice4)))
   OR q.correct_choice <> c.correct_choice;

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Андрианова Мария Ивановна - Группа 241-361 - Лабораторная работа - Результаты</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="header-content">
            <img src="Логотип.webp" alt="Логотип Московского Политеха" class="university-logo">
            <div class="header-info">
                <h1>Лабораторная работа №10. Анализ текста</h1>
                <div class="student-details">
                    <p><strong>ФИО:</strong> Андрианова Мария Ивановна</p>
                    <p><strong>Группа:</strong> 241-361</p>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="content-wrapper">
            <?php
            // Функция подсчет количества повторений каждого символа в тексте
            function test_symbs($text) 
            { 
                $symbs = array();
                $l_text = strtolower($text); 
                
                for($i = 0; $i < strlen($l_text); $i++)  
                { 
                    if(isset($symbs[$l_text[$i]])) {  
                        $symbs[$l_text[$i]]++;
                    } else {
                        $symbs[$l_text[$i]] = 1;
                    }
                } 
                return $symbs;
            }
            
            function test_it($text) 
            {
                echo '<div class="results-container">';
                echo '<h3>Информация о тексте</h3>';
                echo '<table class="stats-table">';
                echo '<tr><td>Количество символов в тексте (включая пробелы):</td><td>' . strlen($text) . '</td></tr>';
                
                $cifra = array( 
                    '0'=>true, '1'=>true, '2'=>true, '3'=>true, '4'=>true, 
                    '5'=>true, '6'=>true, '7'=>true, '8'=>true, '9'=>true 
                ); 
                
                // массив со всеми буквами
                $all_letters = array();
            
                for($i = ord('a'); $i <= ord('z'); $i++) $all_letters[chr($i)] = true;
                for($i = ord('A'); $i <= ord('Z'); $i++) $all_letters[chr($i)] = true;
            
                for($i = 192; $i <= 223; $i++) $all_letters[chr($i)] = true; 
                for($i = 224; $i <= 255; $i++) $all_letters[chr($i)] = true; 
                $all_letters[chr(168)] = true; // Ё
                $all_letters[chr(184)] = true; // ё
                
                // массив со строчными буквами
                $lower_letters = array();
                
                for($i = ord('a'); $i <= ord('z'); $i++) $lower_letters[chr($i)] = true;
                
                for($i = 224; $i <= 255; $i++) $lower_letters[chr($i)] = true;
                $lower_letters[chr(184)] = true; // ё
                
                // массив с заглавными буквами
                $upper_letters = array();
                
                for($i = ord('A'); $i <= ord('Z'); $i++) $upper_letters[chr($i)] = true;
                
                for($i = 192; $i <= 223; $i++) $upper_letters[chr($i)] = true;
                $upper_letters[chr(168)] = true; // Ё
                
                // массив со знаками препинания
                $punctuation = array( 
                    '.'=>true, ','=>true, '!'=>true, '?'=>true, ';'=>true, 
                    ':'=>true, chr(151)=>true, // — (тире в CP1251)
                    '-'=>true, '"'=>true, "'"=>true, 
                    '('=>true, ')'=>true, chr(133)=>true // … (многоточие в CP1251)
                );
                
                $letters_amount = 0; 
                $lower_amount = 0;
                $upper_amount = 0;
                $punctuation_amount = 0;
                $cifra_amount = 0;
                $word = '';
                $words = array();
                
                // массив признаков окончания слова
                $end_of_word = array(' '=>true);
                foreach($punctuation as $key => $value) {
                    $end_of_word[$key] = true;
                }
                
                for($i = 0; $i < strlen($text); $i++) 
                { 
                    if(array_key_exists($text[$i], $all_letters)) {
                        $letters_amount++;
                    }
                    
                    if(array_key_exists($text[$i], $lower_letters)) {
                        $lower_amount++;
                    }
                    
                    if(array_key_exists($text[$i], $upper_letters)) {
                        $upper_amount++;
                    }
                    
                    if(array_key_exists($text[$i], $punctuation)) {
                        $punctuation_amount++;
                    }
                    
                    if(array_key_exists($text[$i], $cifra)) {
                        $cifra_amount++; 
                    }
                    
                    if(array_key_exists($text[$i], $end_of_word)) 
                    { 
                        if($word) 
                        { 
                            if(isset($words[$word])) {
                                $words[$word]++; 
                            } else {
                                $words[$word] = 1; 
                            }
                            $word = '';
                        } 
                    } 
                    else 
                    { 
                        $word .= $text[$i];
                        
                        if($i == strlen($text)-1) {
                            if($word) 
                            { 
                                if(isset($words[$word])) {
                                    $words[$word]++; 
                                } else {
                                    $words[$word] = 1; 
                                }
                                $word = '';
                            }
                        }
                    } 
                } 
                
                echo '<tr><td>Количество букв:</td><td>' . $letters_amount . '</td></tr>';
                echo '<tr><td>Количество строчных букв:</td><td>' . $lower_amount . '</td></tr>';
                echo '<tr><td>Количество заглавных букв:</td><td>' . $upper_amount . '</td></tr>';
                echo '<tr><td>Количество знаков препинания:</td><td>' . $punctuation_amount . '</td></tr>';
                echo '<tr><td>Количество цифр:</td><td>' . $cifra_amount . '</td></tr>'; 
                echo '<tr><td>Количество слов:</td><td>' . count($words) . '</td></tr>'; 
                echo '</table>';
                echo '</div>';
                
                $symbs_array = test_symbs($text);
                
                echo '<div class="results-container">';
                echo '<h3>Количество вхождений каждого символа текста (без различия верхнего и нижнего регистров)</h3>';
                echo '<table class="results-table">';
                echo '<tr><th>Символ</th><th>Количество вхождений</th></tr>';
                
                ksort($symbs_array);
                foreach($symbs_array as $char => $count) {
                    if($char != ' ') {
                        $utf8_char = iconv("cp1251", "utf-8", $char);
                        $display_char = htmlspecialchars($utf8_char);
                        if($char == "\n") $display_char = '[перенос строки]';
                        elseif($char == "\t") $display_char = '[табуляция]';
                        elseif($char == chr(151)) $display_char = '—';
                        elseif($char == chr(133)) $display_char = '…';
                        echo '<tr><td>' . $display_char . '</td><td>' . $count . '</td></tr>';
                    }
                }
                echo '</table>';
                echo '</div>';
                
                echo '<div class="results-container">';
                echo '<h3>Список всех слов в тексте и количество их вхождений (отсортированный по алфавиту)</h3>';
                echo '<table class="results-table">';
                echo '<tr><th>Слово</th><th>Количество вхождений</th></tr>';
                
                ksort($words);
                foreach($words as $word => $count) {
                    $utf8_word = iconv("cp1251", "utf-8", $word);
                    echo '<tr><td>' . htmlspecialchars($utf8_word) . '</td><td>' . $count . '</td></tr>';
                }
                echo '</table>';
                echo '</div>';
            }
            
            if(isset($_POST['data']) && $_POST['data'])
            { 
                echo '<div class="src_text">' . htmlspecialchars($_POST['data']) . '</div>'; 
                test_it(iconv("utf-8", "cp1251", $_POST['data']));
            } 
            else
            {
                echo '<div class="src_error">Нет текста для анализа</div>';
            }
            ?>
            
            <div class="center-container">
                <a href="index.html" class="back-button">Другой анализ</a>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>Московский политехнический университет</p>
            <p>© 2025 Лабораторная работа №10</p>
        </div>
    </footer>
</body>
</html>
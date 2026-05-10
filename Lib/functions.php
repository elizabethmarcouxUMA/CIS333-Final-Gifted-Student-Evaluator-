<?php
    function loadStudents($filename) {
        $students = [];

        if (!file_exists($filename)) {
            return $students;
        }

        $file= fopen($filename,"r");
        
        $headers = fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            $students[] = array_combine($headers, $row);
        }

        fclose($file);
        return $students;
    }

    function saveStudent($filename, $studentData) {
        $file = fopen($filename, "a");

        fputcsv($file, $studentData);

        fclose($file);
    }
    
    function calculatePoints($student) {
        $points = 0;

        $cognitive = [
            'Verbal_Percentile',
            'Quantitative_Percentile',
            'Nonverbal_Percentile',
        ];
        foreach ($cognitive as $field) {
            $score = (int)$student[$field];

        foreach ($cognitive as $field) {
            $score = (int)$student[$field];
            
            if ($score >=95) {
                $points +=2;
            } elseif ($score >=90) { 
                $points +=1;
            }
        }
    }
        
        $academic = [
            'Math_Percentile',
            'Reading_Percentile',
            'Creativity_Percentile',
            'Class_Grade_Percent'
        ];
        foreach ($academic as $field) {
            if ((int)$student[$field] >= 90) {
                $points += 1;
            }
        }
        if (strtolower(trim($student['Teacher_Referral'])) === 'yes') {
            $points += 1;
        }
        if (strtolower(trim($student['Work_Ethic'])) === 'yes') {
            $points += 1;
        }
        return $points;
    }

    function getStatus($points) {
        if ($points >= 9) {
            return "Gifted";
        } elseif ($points >= 6) {
            return "Needs Review";
        } else {
            return "Not Gifted";
        }
    }
?>
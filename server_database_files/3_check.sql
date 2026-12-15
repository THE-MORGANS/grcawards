-- GRC Awards: paste into the SQL tab of any of the four databases. It changes nothing.

SELECT DATABASE() AS updated_database,
  (SELECT COUNT(*) FROM awards a JOIN award_programs p ON p.id = a.award_program_id WHERE p.name = 'GRCFinCrimeAwards2027') AS awards_2027_should_be_30,
  (SELECT COUNT(*) FROM award_rubric_criteria r JOIN awards a ON a.id = r.award_id JOIN award_programs p ON p.id = a.award_program_id WHERE p.name = 'GRCFinCrimeAwards2027') AS criteria_should_be_150;

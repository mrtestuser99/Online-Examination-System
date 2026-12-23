<?php
session_start();
if(!isset($_SESSION['student_id'])){header('Location: index.php');exit;}
require 'db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: exams.php');exit;}
$studentId=(int)$_SESSION['student_id'];$examId=filter_input(INPUT_POST,'exam_id',FILTER_VALIDATE_INT);$answers=$_POST['answers']??[];
if(!$examId||!is_array($answers)){header('Location: exams.php');exit;}
$stmt=$conn->prepare('SELECT exam_name FROM exams WHERE id=?');$stmt->bind_param('i',$examId);$stmt->execute();$exam=$stmt->get_result()->fetch_assoc();$stmt->close();
if(!$exam){header('Location: exams.php');exit;}
$stmt=$conn->prepare('SELECT id,correct_answer FROM questions WHERE exam_id=?');$stmt->bind_param('i',$examId);$stmt->execute();$questions=$stmt->get_result();$score=0;$total=0;
while($question=$questions->fetch_assoc()){$total++;$answer=$answers[$question['id']]??'';if(is_string($answer)&&strtoupper($answer)===strtoupper($question['correct_answer']))$score++;}
if(!$total){header('Location: exams.php');exit;}

// Serialize submissions for the same student and subject to prevent duplicate rows.
$lockName='exam_result_'.$studentId.'_'.$examId;$lockStmt=$conn->prepare('SELECT GET_LOCK(?,5) AS acquired');$lockStmt->bind_param('s',$lockName);$lockStmt->execute();$locked=(int)($lockStmt->get_result()->fetch_assoc()['acquired']??0)===1;$lockStmt->close();
if(!$locked){header('Location: exams.php');exit;}
$stmt=$conn->prepare('SELECT id FROM results WHERE student_id=? AND exam_id=? ORDER BY id DESC');$stmt->bind_param('ii',$studentId,$examId);$stmt->execute();$existing=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();
if($existing){$resultId=(int)$existing[0]['id'];$stmt=$conn->prepare('UPDATE results SET score=?,total_questions=?,created_at=CURRENT_TIMESTAMP WHERE id=?');$stmt->bind_param('iii',$score,$total,$resultId);$stmt->execute();$stmt->close();$stmt=$conn->prepare('DELETE FROM results WHERE student_id=? AND exam_id=? AND id<>?');$stmt->bind_param('iii',$studentId,$examId,$resultId);$stmt->execute();$stmt->close();}
else{$stmt=$conn->prepare('INSERT INTO results(student_id,exam_id,score,total_questions) VALUES(?,?,?,?)');$stmt->bind_param('iiii',$studentId,$examId,$score,$total);$stmt->execute();$stmt->close();}
$release=$conn->prepare('SELECT RELEASE_LOCK(?)');$release->bind_param('s',$lockName);$release->execute();$release->close();
$percentage=round($score*100/$total,1);$name=$_SESSION['username']??'Student';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Exam Result</title><style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;background:linear-gradient(135deg,#eff6ff,#e0e7ff);font-family:Arial,sans-serif;color:#172033}.card{width:min(540px,100%);background:#fff;padding:32px;border-radius:20px;text-align:center;box-shadow:0 18px 50px #1e3a8a20}.badge{font-size:42px}.card h1{color:#1e40af;margin:8px}.score{font-size:32px;font-weight:800;margin:20px 0 4px;color:#1d4ed8}.track{height:18px;background:#e2e8f0;border-radius:20px;overflow:hidden;margin:16px 0 24px}.bar{height:100%;width:<?= $percentage ?>%;background:linear-gradient(90deg,#38bdf8,#2563eb);border-radius:20px}.btn{display:inline-block;margin-top:10px;background:#2563eb;color:white;padding:12px 18px;border-radius:9px;text-decoration:none;font-weight:bold}.muted{color:#64748b}
</style></head><body><main class="card"><div class="badge">🎉</div><h1>Exam Complete</h1><p class="muted"><?= htmlspecialchars($name,ENT_QUOTES,'UTF-8') ?> · <?= htmlspecialchars($exam['exam_name'],ENT_QUOTES,'UTF-8') ?></p><div class="score"><?= $score ?> / <?= $total ?></div><div class="muted">Your score: <?= number_format($percentage,1) ?>%</div><div class="track" role="img" aria-label="Score <?= number_format($percentage,1) ?> percent"><div class="bar"></div></div><a class="btn" href="exams.php">Back to Student Dashboard</a></main></body></html>

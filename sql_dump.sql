-- Вариант 28. Антикафе
-- Сложный запрос: сводка по дате визита
-- GROUP BY + HAVING. Для каждой даты: чеков, гостей, суммарные минуты,
-- суммарная стоимость по минутам (минуты x 4 ₽) и средняя длительность.
-- Только даты, по которым не менее 2 чеков.

SELECT
    r.visit_date,
    COUNT(*)                                                          AS receipts_count,
    COUNT(DISTINCT r.guest_id)                                        AS guests_count,
    SUM(TIMESTAMPDIFF(MINUTE, r.start_time, r.end_time))              AS total_minutes,
    ROUND(SUM(TIMESTAMPDIFF(MINUTE, r.start_time, r.end_time)) * 4, 2) AS total_cost,
    ROUND(AVG(TIMESTAMPDIFF(MINUTE, r.start_time, r.end_time)), 1)    AS avg_minutes
FROM receipts r
GROUP BY r.visit_date
HAVING COUNT(*) >= 2
ORDER BY r.visit_date;

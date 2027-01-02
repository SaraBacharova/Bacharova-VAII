<?php

// Vytvorené s pomocou AI

namespace App\Controllers;

use App\Models\DiaryEntry;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class StatisticsController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /** Štatistika prečítaných kníh prihláseného používateľa. */
    public function index(Request $request): Response
    {
        $userId = $this->user->getIdentity()->getId();

        $total = DiaryEntry::executeRawSQL(
            "SELECT COUNT(*) AS cnt FROM `diaryEntries` WHERE `userId` = ? AND `status` = 'read'",
            [$userId]
        );

        $byYear = DiaryEntry::executeRawSQL(
            "SELECT YEAR(`finishedAt`) AS label, COUNT(*) AS cnt
             FROM `diaryEntries`
             WHERE `userId` = ? AND `status` = 'read'
             GROUP BY YEAR(`finishedAt`)
             ORDER BY label DESC",
            [$userId]
        );

        $byGenre = DiaryEntry::executeRawSQL(
            "SELECT g.`name` AS label, COUNT(*) AS cnt
             FROM `diaryEntries` d
             LEFT JOIN `bookGenres` bg ON bg.`bookId` = d.`bookId`
             LEFT JOIN `genres` g ON g.`id` = bg.`genreId`
             WHERE d.`userId` = ? AND d.`status` = 'read'
             GROUP BY g.`id`, g.`name`
             ORDER BY cnt DESC, label",
            [$userId]
        );

        return $this->html([
            'total' => (int)$total[0]['cnt'],
            'byYear' => $byYear,
            'byGenre' => $byGenre,
        ]);
    }
}
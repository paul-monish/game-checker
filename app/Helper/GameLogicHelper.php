<?php

namespace App\Helpers;

class GameLogicHelper
{
    private $boardSize = 8;

    public function isMoveValid($board, $fromX, $fromY, $toX, $toY, $player)
    {
        if ($fromX < 0 || $fromX >= $this->boardSize || $fromY < 0 || $fromY >= $this->boardSize
            || $toX < 0 || $toX >= $this->boardSize || $toY < 0 || $toY >= $this->boardSize) {
            return false;
        }

        $piece = $board[$fromY][$fromX];
        $destination = $board[$toY][$toX];

        if ($destination !== null) {
            return false;
        }

        $playerPieces = $player === 1 ? ['r', 'R'] : ['b', 'B'];
        $opponentPieces = $player === 1 ? ['b', 'B'] : ['r', 'R'];

        if (!in_array($piece, $playerPieces)) {
            return false;
        }

        $dx = $toX - $fromX;
        $dy = $toY - $fromY;

        if ($piece === 'r' || $piece === 'b') {
            $forward = $piece === 'r' ? -1 : 1;

            if ($dy === $forward && abs($dx) === 1) {
                return true;
            }

            if ($dy === $forward * 2 && abs($dx) === 2) {
                $midX = $fromX + $dx / 2;
                $midY = $fromY + $dy / 2;
                $midPiece = $board[$midY][$midX];

                if (in_array($midPiece, $opponentPieces)) {
                    return true;
                }
            }
        }

        if ($piece === 'R' || $piece === 'B') {
            if (abs($dy) === 1 && abs($dx) === 1) {
                return true;
            }

            if (abs($dy) === 2 && abs($dx) === 2) {
                $midX = $fromX + $dx / 2;
                $midY = $fromY + $dy / 2;
                $midPiece = $board[$midY][$midX];

                if (in_array($midPiece, $opponentPieces)) {
                    return true;
                }
            }
        }

        return false;
    }

    public function applyMove(&$board, $fromX, $fromY, $toX, $toY)
    {
        $piece = $board[$fromY][$fromX];
        $board[$fromY][$fromX] = null;
        $board[$toY][$toX] = $piece;

        $dx = $toX - $fromX;
        $dy = $toY - $fromY;

        if (abs($dx) === 2 && abs($dy) === 2) {
            $midX = $fromX + $dx / 2;
            $midY = $fromY + $dy / 2;
            $board[$midY][$midX] = null;
        }

        if ($piece === 'r' && $toY === 0) {
            $board[$toY][$toX] = 'R';
        }
        if ($piece === 'b' && $toY === ($this->boardSize - 1)) {
            $board[$toY][$toX] = 'B';
        }
    }

    public function checkWin($board, $player)
    {
        $opponentPieces = $player === 1 ? ['b', 'B'] : ['r', 'R'];

        foreach ($board as $row) {
            foreach ($row as $cell) {
                if (in_array($cell, $opponentPieces)) {
                    return false;
                }
            }
        }
        return true;
    }
}

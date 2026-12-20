<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class OverviewController
{
    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $html = $this->templates->render('overview/shell', [
            'title' => 'Обзор — INSIGHTPRO',
            'user' => SessionAuth::user(),
            'education' => [
                [
                    'href' => '/first-day',
                    'title' => 'Первый день',
                    'description' => 'Онбординг МПП: продукт, инструменты, план первого дня без холодных звонков.',
                ],
                [
                    'href' => '/guide',
                    'title' => 'Практическое руководство',
                    'description' => 'Блок 1 до презентации: база, CRM, ЛПР, переписка и назначение встречи.',
                ],
                [
                    'href' => '/sales-meeting',
                    'title' => 'Навигатор продающей встречи',
                    'description' => 'Маршрут встречи, сценарии, возражения и ИИ-тренажёр переговоров.',
                ],
                [
                    'href' => '/education',
                    'title' => 'Курс МПП',
                    'description' => 'Полная программа из 30 уроков с заданиями, тестами и учебным журналом.',
                ],
            ],
            'rop' => [
                [
                    'href' => '/rop/readiness',
                    'title' => 'Оценка готовности к работе',
                    'description' => 'Встреча после первого дня: диалог, баллы и решение директора.',
                ],
                [
                    'href' => '/rop/skills-map',
                    'title' => 'Карта знаний и навыков',
                    'description' => 'Наблюдения по дням программы и итоговая оценка за 30 дней.',
                ],
                [
                    'href' => '/rop/presentation',
                    'title' => 'Оценка презентации',
                    'description' => 'Чек-лист этапов продающей встречи и компетенции МПП.',
                ],
                [
                    'href' => '/rop/practice',
                    'title' => 'Оценка практических навыков',
                    'description' => 'Наблюдение звонков, CRM и самостоятельной работы менеджера.',
                ],
            ],
            'tools' => [
                [
                    'href' => '/agents',
                    'title' => 'Работа с агентами',
                    'description' => 'Пошаговая инструкция партнёрского направления КВАНТ.',
                ],
                [
                    'href' => '/navigator',
                    'title' => 'Навигатор переговоров',
                    'description' => 'Рабочее пространство: подготовка, звонок, банк выгод, возражения и разбор.',
                ],
                /*
                [
                    'href' => '/navigator-guide',
                    'title' => 'Справочник переговоров',
                    'description' => 'Справочник по переговорам: логика встречи, сценарии, демо и возражения.',
                ],
                */
                [
                    'href' => '/kp',
                    'title' => 'Конструктор КП',
                    'description' => 'Сборка коммерческого предложения под задачу клиента.',
                ],
                [
                    'href' => '/perepiska',
                    'title' => 'Готовые сообщения',
                    'description' => 'Шаблоны переписки, подогрева и записи на презентацию.',
                ],
                [
                    'href' => '/diagnostic',
                    'title' => 'Диагностический опросник',
                    'description' => 'Опросник для оценки потенциала привлечения клиентов и запуска пилота.',
                ],
            ],
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
}
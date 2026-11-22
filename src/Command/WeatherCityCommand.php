<?php

namespace App\Command;

use App\Service\WeatherUtil;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'weather:city',
    description: 'Shows weather report for country code and city name',
)]
class WeatherCityCommand
{
    public function __construct(
        private readonly WeatherUtil $weatherUtil,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Country code, e.g. PL')] string $countryCode,
        #[Argument('City name, e.g. Szczecin')] string $city,
    ): int {
        $measurements = $this->weatherUtil->getWeatherForCountryAndCity($countryCode, $city);
        if (!$measurements) {
            $io->error(sprintf('No weather data for %s (%s).', $city, $countryCode));
            return Command::FAILURE;
        }

        $io->writeln(sprintf('Location: %s (%s)', $city, $countryCode));
        $io->table(['Date', 'Temperature [C]'], array_map(fn($m) => [
            $m->getDate()->format('Y-m-d'),
            $m->getTemperatureC(),
        ], $measurements));

        return Command::SUCCESS;
    }
}

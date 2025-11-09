<?php

namespace App\Command;

use App\Repository\LocationRepository;
use App\Service\WeatherUtil;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'weather:city',
    description: 'Displays measurements for city in country',
)]
class WeatherCityCommand extends Command
{
    public function __construct(
        private readonly WeatherUtil $weatherUtil,
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('country_code', InputArgument::REQUIRED, 'Country code (e.g., PL)')
            ->addArgument('city_name', InputArgument::REQUIRED, 'City name (e.g., Szczecin)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $style = new SymfonyStyle($input, $output);

        $countryCode = $input->getArgument('country_code');
        $cityName = $input->getArgument('city_name');

        $weatherData = $this->weatherUtil->getWeatherForCountryAndCity($countryCode, $cityName);

        $style->writeln(sprintf('Location: %s', $cityName));

        $tableData = array_map(function ($measurement) {
            return [
                $measurement->getDate()->format('Y-m-d'),
                $measurement->getCelsius(),
            ];
        }, $weatherData);

        $style->table(['Date', 'Temperature'], $tableData);

        return Command::SUCCESS;
    }
}

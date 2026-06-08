<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use App\Http\Controllers\IotController;

class MqttSubscriber extends Command
{
    // Ini nama perintah yang akan kita panggil nanti di terminal
    protected $signature = 'mqtt:subscribe';
    protected $description = 'Mendengarkan kiriman data sensor dari ESP32 via MQTT Broker';

    public function handle()
    {
        // IP Static laptopmu yang kemarin sudah dikunci
        $server = 'mosquitto_broker'; 
        $port = 1883;
        $clientId = 'laravel_subscriber';

        $mqtt = new MqttClient($server, $port, $clientId);
        $mqtt->connect();
        $this->info("Laravel MQTT Subscriber mulai berjalan... Menunggu data dari ESP32.");

        // Laravel akan menguping topik bernama "sawah/irigasi"
        $mqtt->subscribe('sawah/irigasi', function ($topic, $message) {
            $this->info("Data Masuk dari ESP32: {$message}");

            // Mengubah format JSON dari ESP32 menjadi Array PHP
            $cleanData = json_decode($message, true);

            if ($cleanData) {
                // Instansiasi Controller tempat logika Fuzzy kamu berada
                $iotController = new IotController();
                
                // Menirukan struktur Request HTTP lama agar kamu TIDAK PERLU merombak logika Fuzzy di controller
                $fakeRequest = new \Illuminate\Http\Request([
                    'kelembapan_tanah' => $cleanData['kelembapan'],
                    'suhu_udara' => $cleanData['suhu']
                ]);

                // Eksekusi fungsi simpan data dan logika fuzzy secara internal
                $iotController->simpanData($fakeRequest);
                $this->info("Data sukses diproses Logika Fuzzy & Masuk DB!");
            }
        }, 0);

        $mqtt->loop(true);
    }
}
<?php

namespace App\Support;

/**
 * Canonical mock dataset for the Solar energy vertical — a faithful PHP port of
 * solar/react src/data/mock.ts (+ the simulate() helper from query.ts). The data
 * is generated deterministically (mulberry32 seeded) so it is identical across
 * reloads/builds and matches the React reference. Serialized into window.SO by
 * the Blade <head> and consumed by the Alpine stores (so-solar / so-sim).
 *
 * All monetary amounts are BRL; energy is kWh and power kWp.
 */
class SoData
{
    // ── Curated Unsplash photo sets (IDs verificados) ─────────────────────
    private const IMG = [
        'solar'  => ['1509391366360-2e959784a276', '1497440001374-f26997328c1b', '1565098772267-60af42b81ef2', '1624397640148-949b1732bb0a', '1551135049-8a33b5883817', '1590859808308-3d2d9c515b1a', '1619468129361-605ebea04b44', '1594818379496-da1e345b0ded', '1620641788421-7a1c342ea42e'],
        'people' => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($i = 0; $i < strlen($s); $i++) {
            $h = (($h * 31 + ord($s[$i])) & 0xFFFFFFFF);
        }
        return $h;
    }

    private static function imgCategory(string $seed): string
    {
        if (preg_match('/client|user|person|team|member|author|testi|review|avatar|profile|staff/i', $seed)) {
            return 'people';
        }
        return 'solar';
    }

    public static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    /** Photo URL relevante ao tema solar (determinístico via slug + index). */
    public static function photoUrl(string $slug, int $i, int $w = 800, int $h = 600): string
    {
        $cat = self::imgCategory($slug);
        $ids = self::IMG[$cat] ?? self::IMG['solar'];
        return self::unsplash($ids[self::imgHash("{$slug}-{$i}") % count($ids)], $w, $h);
    }

    private static function av(int $seed): string
    {
        $ids = self::IMG['people'];
        return self::unsplash($ids[self::imgHash("client-{$seed}") % count($ids)], 120, 120);
    }

    // ── Simulation constants (mirror data/stages.ts) ───────────────────────
    public const TARIFF = 0.92;
    public const SUN_HOURS = 4.6;
    public const KWH_PER_KWP_MONTH = self::SUN_HOURS * 30 * 0.78; // ≈ 107.6
    public const COST_PER_KWP = 4200;
    public const MIN_BILL_KWH = 50;
    public const CO2_PER_KWH = 0.0817;

    /** Deterministic PRNG state (mulberry32), seeded like the React mock. */
    private int $a;

    private function __construct()
    {
        $this->a = 20260531 & 0xFFFFFFFF;
    }

    /** 32-bit integer multiply (Math.imul). */
    private function imul(int $x, int $y): int
    {
        $x &= 0xFFFFFFFF;
        $y &= 0xFFFFFFFF;
        $xl = $x & 0xFFFF;
        $xh = ($x >> 16) & 0xFFFF;
        $r = ($xl * $y) + ((($xh * $y) & 0xFFFF) << 16);
        return $r & 0xFFFFFFFF;
    }

    /** Faithful mulberry32 step returning a float in [0,1). */
    private function rngValue(): float
    {
        $this->a = ($this->a + 0x6D2B79F5) & 0xFFFFFFFF;
        $t = $this->a;
        $t = $this->imul($t ^ ($t >> 15), 1 | $t);
        $t = ($t + $this->imul($t ^ ($t >> 7), 61 | $t)) & 0xFFFFFFFF;
        $t = ($t ^ ($t >> 14)) & 0xFFFFFFFF;
        return $t / 4294967296;
    }

    private function between(float $min, float $max): float
    {
        return $min + $this->rngValue() * ($max - $min);
    }

    /** @param array $arr @return mixed */
    private function pick(array $arr)
    {
        return $arr[(int) floor($this->rngValue() * count($arr))];
    }

    private static function daysAgo(int $days): string
    {
        return gmdate('Y-m-d\TH:i:s.000\Z', time() - $days * 86400);
    }

    private static function daysAhead(int $days): string
    {
        return gmdate('Y-m-d\TH:i:s.000\Z', time() + $days * 86400);
    }

    // ── Core simulation (mirror query.ts simulate) ─────────────────────────
    /** @return array<string,int|float> */
    public static function simulate(float $bill, int $panelWp = 550): array
    {
        $safeBill = max($bill, 0);
        $consumptionKwh = max($safeBill / self::TARIFF, 0);
        $targetGen = max($consumptionKwh - self::MIN_BILL_KWH, $consumptionKwh * 0.95);
        $kwpRaw = $targetGen / self::KWH_PER_KWP_MONTH;
        $panels = max(1, (int) round(($kwpRaw * 1000) / $panelWp));
        $kwp = round((($panels * $panelWp) / 1000) * 100) / 100;
        $generation = (int) round($kwp * self::KWH_PER_KWP_MONTH);
        $investment = (int) round($kwp * self::COST_PER_KWP);
        $offsetKwh = min($generation, max($consumptionKwh - self::MIN_BILL_KWH, 0));
        $monthlySaving = (int) round($offsetKwh * self::TARIFF);
        $annualSaving = $monthlySaving * 12;
        $paybackMonths = $monthlySaving > 0 ? (int) round($investment / $monthlySaving) : 0;
        $saving25y = (int) round($annualSaving * 25 - $investment);
        $co2PerYear = (int) round($generation * 12 * self::CO2_PER_KWH);

        return [
            'consumptionKwh' => (int) round($consumptionKwh),
            'kwp' => $kwp,
            'panels' => $panels,
            'generation' => $generation,
            'investment' => $investment,
            'monthlySaving' => $monthlySaving,
            'annualSaving' => $annualSaving,
            'paybackMonths' => $paybackMonths,
            'saving25y' => $saving25y,
            'co2PerYear' => $co2PerYear,
        ];
    }

    // ── Equipment catalogue ────────────────────────────────────────────────
    /** @return list<array<string,mixed>> */
    public static function equipment(): array
    {
        return [
            ['id' => 'eq-p1', 'kind' => 'painel', 'brand' => 'Canadian Solar', 'model' => 'HiKu7 550W', 'power' => 550],
            ['id' => 'eq-p2', 'kind' => 'painel', 'brand' => 'JA Solar', 'model' => 'DeepBlue 4.0 555W', 'power' => 555],
            ['id' => 'eq-p3', 'kind' => 'painel', 'brand' => 'Trina Solar', 'model' => 'Vertex S+ 575W', 'power' => 575],
            ['id' => 'eq-p4', 'kind' => 'painel', 'brand' => 'Jinko Solar', 'model' => 'Tiger Neo 580W', 'power' => 580],
            ['id' => 'eq-p5', 'kind' => 'painel', 'brand' => 'BYD', 'model' => 'MLK-36 540W', 'power' => 540],
            ['id' => 'eq-i1', 'kind' => 'inversor', 'brand' => 'Growatt', 'model' => 'MIN 5000TL-X', 'power' => 5],
            ['id' => 'eq-i2', 'kind' => 'inversor', 'brand' => 'Fronius', 'model' => 'Primo 8.2', 'power' => 8.2],
            ['id' => 'eq-i3', 'kind' => 'inversor', 'brand' => 'SMA', 'model' => 'Sunny Tripower 10', 'power' => 10],
            ['id' => 'eq-i4', 'kind' => 'inversor', 'brand' => 'WEG', 'model' => 'SIW300H 15kW', 'power' => 15],
            ['id' => 'eq-i5', 'kind' => 'inversor', 'brand' => 'Huawei', 'model' => 'SUN2000 20KTL', 'power' => 20],
        ];
    }

    /** @return list<array<string,mixed>> */
    private function panels(): array
    {
        return array_values(array_filter(self::equipment(), fn ($e) => $e['kind'] === 'painel'));
    }

    /** @return list<array<string,mixed>> */
    private function inverters(): array
    {
        return array_values(array_filter(self::equipment(), fn ($e) => $e['kind'] === 'inversor'));
    }

    /** @return array<string,mixed> */
    private function inverterFor(float $kwp): array
    {
        $sorted = $this->inverters();
        usort($sorted, fn ($a, $b) => $a['power'] <=> $b['power']);
        foreach ($sorted as $inv) {
            if ($inv['power'] >= $kwp * 0.8) {
                return $inv;
            }
        }
        return $sorted[count($sorted) - 1];
    }

    // ── People / places ────────────────────────────────────────────────────
    private const FIRST = ['Marina', 'Rafael', 'Beatriz', 'Lucas', 'Camila', 'Felipe', 'Juliana', 'Thiago', 'Larissa', 'Bruno', 'Patrícia', 'Gustavo', 'Aline', 'Rodrigo', 'Fernanda', 'Diego', 'Carolina', 'André', 'Vanessa', 'Marcelo', 'Renata', 'Eduardo', 'Letícia', 'Vinícius', 'Sofia', 'Henrique', 'Gabriela', 'Leonardo', 'Isabela', 'Pedro'];

    private const LAST = ['Almeida', 'Souza', 'Oliveira', 'Costa', 'Pereira', 'Lima', 'Carvalho', 'Ribeiro', 'Gomes', 'Martins', 'Rocha', 'Barbosa', 'Araújo', 'Fernandes', 'Cardoso', 'Teixeira', 'Moreira', 'Nunes', 'Mendes', 'Freitas'];

    private const CITIES = [
        ['Campinas', 'SP'], ['Ribeirão Preto', 'SP'], ['Sorocaba', 'SP'], ['São José dos Campos', 'SP'],
        ['Belo Horizonte', 'MG'], ['Uberlândia', 'MG'], ['Curitiba', 'PR'], ['Londrina', 'PR'],
        ['Goiânia', 'GO'], ['Brasília', 'DF'], ['Fortaleza', 'CE'], ['Recife', 'PE'],
        ['Florianópolis', 'SC'], ['Joinville', 'SC'], ['Porto Alegre', 'RS'], ['Salvador', 'BA'],
    ];

    private const ROOFS = ['ceramico', 'metalico', 'laje', 'fibrocimento', 'solo'];
    private const ORIGINS = ['site', 'indicacao', 'anuncio', 'feira', 'whatsapp'];
    private const TEAMS = ['Equipe Alpha', 'Equipe Bravo', 'Equipe Charlie', 'Equipe Delta'];

    private function fullName(int $i): string
    {
        return self::FIRST[$i % count(self::FIRST)] . ' ' . self::LAST[($i * 3) % count(self::LAST)];
    }

    private function emailFor(string $name, int $i): string
    {
        $handle = $this->stripAccents($name);
        $handle = preg_replace('/\s+/', '.', $handle);
        return $handle . $i . '@email.com';
    }

    private function stripAccents(string $s): string
    {
        $s = strtolower($s);
        $map = [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'ê' => 'e', 'è' => 'e', 'ë' => 'e',
            'í' => 'i', 'î' => 'i', 'ì' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ò' => 'o', 'ö' => 'o',
            'ú' => 'u', 'û' => 'u', 'ù' => 'u', 'ü' => 'u',
            'ç' => 'c', 'ñ' => 'n',
        ];
        return strtr($s, $map);
    }

    private function phoneFor(int $i): string
    {
        $ddd = 11 + ($i % 80);
        $a = 90000 + (int) floor($this->rngValue() * 9999);
        $b = 1000 + (int) floor($this->rngValue() * 8999);
        return sprintf('(%d) 9%s-%d', $ddd, substr((string) $a, 0, 4), $b);
    }

    // ── Builders ────────────────────────────────────────────────────────────
    /** @return list<array<string,mixed>> */
    private function buildLeads(): array
    {
        $plan = array_merge(
            array_fill(0, 7, 'novo'),
            array_fill(0, 6, 'contatado'),
            array_fill(0, 6, 'proposta'),
            array_fill(0, 7, 'fechado'),
            array_fill(0, 4, 'perdido'),
        );

        $leads = [];
        foreach ($plan as $i => $status) {
            $name = $this->fullName($i);
            [$city, $state] = self::CITIES[$i % count(self::CITIES)];
            $created = $status === 'novo'
                ? (int) floor($this->between(0, 10))
                : (int) floor($this->between(8, 180));
            $leads[] = [
                'id' => 'lead-' . ($i + 1),
                'name' => $name,
                'email' => $this->emailFor($name, $i + 1),
                'phone' => $this->phoneFor($i),
                'city' => $city,
                'state' => $state,
                'bill' => (int) round($this->between(180, 1900) / 10) * 10,
                'roof' => self::ROOFS[$i % count(self::ROOFS)],
                'status' => $status,
                'origin' => self::ORIGINS[($i * 2) % count(self::ORIGINS)],
                'createdAt' => self::daysAgo($created),
                'note' => $i % 4 === 0 ? 'Cliente interessado em incluir baterias na proposta.' : null,
            ];
        }

        usort($leads, fn ($a, $b) => strtotime($b['createdAt']) <=> strtotime($a['createdAt']));

        return $leads;
    }

    /**
     * @param  list<array<string,mixed>>  $leads
     * @return list<array<string,mixed>>
     */
    private function buildProposals(array $leads): array
    {
        $proposals = [];
        $eligible = array_values(array_filter($leads, fn ($l) => in_array($l['status'], ['proposta', 'fechado', 'perdido'], true)));
        $seq = 0;
        foreach ($eligible as $lead) {
            $sim = self::simulate($lead['bill'], $this->pick($this->panels())['power']);
            $panel = $this->pick($this->panels());
            $inv = $this->inverterFor($sim['kwp']);
            $seq++;
            if ($lead['status'] === 'fechado') {
                $status = 'aceita';
            } elseif ($lead['status'] === 'perdido') {
                $status = 'recusada';
            } else {
                $status = $this->rngValue() > 0.4 ? 'enviada' : 'rascunho';
            }
            $proposals[] = [
                'id' => 'prop-' . $seq,
                'leadId' => $lead['id'],
                'client' => $lead['name'],
                'city' => $lead['city'],
                'kwp' => $sim['kwp'],
                'panels' => $sim['panels'],
                'panelModel' => $panel['brand'] . ' ' . $panel['model'],
                'inverter' => $inv['brand'] . ' ' . $inv['model'],
                'investment' => $sim['investment'],
                'monthlySaving' => $sim['monthlySaving'],
                'annualSaving' => $sim['annualSaving'],
                'paybackMonths' => $sim['paybackMonths'],
                'generation' => $sim['generation'],
                'status' => $status,
                'createdAt' => self::daysAgo((int) floor($this->between(2, 150))),
            ];
        }

        $contacted = array_values(array_filter($leads, fn ($l) => $l['status'] === 'contatado'));
        while (count($proposals) < 24 && $contacted) {
            $lead = $this->pick($contacted);
            $sim = self::simulate($lead['bill'], $this->pick($this->panels())['power']);
            $panel = $this->pick($this->panels());
            $inv = $this->inverterFor($sim['kwp']);
            $seq++;
            $proposals[] = [
                'id' => 'prop-' . $seq,
                'leadId' => $lead['id'],
                'client' => $lead['name'],
                'city' => $lead['city'],
                'kwp' => $sim['kwp'],
                'panels' => $sim['panels'],
                'panelModel' => $panel['brand'] . ' ' . $panel['model'],
                'inverter' => $inv['brand'] . ' ' . $inv['model'],
                'investment' => $sim['investment'],
                'monthlySaving' => $sim['monthlySaving'],
                'annualSaving' => $sim['annualSaving'],
                'paybackMonths' => $sim['paybackMonths'],
                'generation' => $sim['generation'],
                'status' => $this->rngValue() > 0.5 ? 'enviada' : 'rascunho',
                'createdAt' => self::daysAgo((int) floor($this->between(1, 60))),
            ];
        }

        usort($proposals, fn ($a, $b) => strtotime($b['createdAt']) <=> strtotime($a['createdAt']));

        return $proposals;
    }

    /**
     * @param  list<array<string,mixed>>  $proposals
     * @return list<array<string,mixed>>
     */
    private function buildProjects(array $proposals): array
    {
        $accepted = array_values(array_filter($proposals, fn ($p) => $p['status'] === 'aceita'));
        $statuses = ['homologacao', 'instalacao', 'concluido'];
        $projects = [];
        foreach ($accepted as $i => $p) {
            $status = $statuses[$i % count($statuses)];
            $progress = $status === 'concluido'
                ? 100
                : ($status === 'instalacao' ? (int) round($this->between(45, 85)) : (int) round($this->between(10, 40)));
            $start = (int) floor($this->between(15, 120));
            $projects[] = [
                'id' => 'proj-' . ($i + 1),
                'proposalId' => $p['id'],
                'client' => $p['client'],
                'city' => $p['city'],
                'kwp' => $p['kwp'],
                'status' => $status,
                'team' => self::TEAMS[$i % count(self::TEAMS)],
                'startDate' => self::daysAgo($start),
                'endDate' => $status === 'concluido'
                    ? self::daysAgo((int) floor($this->between(1, max(2, $start - 5))))
                    : self::daysAhead((int) floor($this->between(5, 45))),
                'progress' => $progress,
            ];
        }

        return $projects;
    }

    /**
     * @param  list<array<string,mixed>>  $projects
     * @return list<array<string,mixed>>
     */
    private function buildSystems(array $projects): array
    {
        $done = array_values(array_filter($projects, fn ($p) => $p['status'] === 'concluido'));
        $installing = array_values(array_filter($projects, fn ($p) => $p['status'] === 'instalacao'));
        $pool = array_merge($done, $installing);
        $systems = [];
        for ($i = 0; $i < 12 && $i < count($pool); $i++) {
            $proj = $pool[$i];
            $monthlyKwh = (int) round($proj['kwp'] * 108 * $this->between(0.92, 1.08));
            $dailyKwh = (int) round(($monthlyKwh / 30) * $this->between(0.8, 1.2));
            $monthsOnline = (int) floor($this->between(3, 30));
            $totalKwh = (int) round($monthlyKwh * $monthsOnline);
            $performance = round($this->between(86, 99) * 10) / 10;
            $systems[] = [
                'id' => 'sys-' . ($i + 1),
                'projectId' => $proj['id'],
                'client' => $proj['client'],
                'city' => $proj['city'],
                'kwp' => $proj['kwp'],
                'panels' => (int) round(($proj['kwp'] * 1000) / 550),
                'panelModel' => $this->pick($this->panels())['model'],
                'inverter' => $this->pick($this->inverters())['model'],
                'dailyKwh' => $dailyKwh,
                'monthlyKwh' => $monthlyKwh,
                'totalKwh' => $totalKwh,
                'savings' => (int) round($totalKwh * 0.92),
                'co2Avoided' => (int) round($totalKwh * 0.0817),
                'performance' => $performance,
                'onlineSince' => self::daysAgo($monthsOnline * 30),
            ];
        }

        return $systems;
    }

    /**
     * @param  list<array<string,mixed>>  $leads
     * @return list<array<string,mixed>>
     */
    private function buildClients(array $leads): array
    {
        $closed = array_values(array_filter($leads, fn ($l) => $l['status'] === 'fechado'));
        $clients = [];
        foreach ($closed as $i => $l) {
            $clients[] = [
                'id' => 'client-' . ($i + 1),
                'leadId' => $l['id'],
                'name' => $l['name'],
                'email' => $l['email'],
                'phone' => $l['phone'],
                'city' => $l['city'],
                'state' => $l['state'],
                'since' => self::daysAgo((int) floor($this->between(20, 200))),
                'avatar' => self::av($i + 1),
            ];
        }

        return $clients;
    }

    // ── Public dataset (memoized, built in mock.ts order) ───────────────────
    /** @var array<string,mixed>|null */
    private static ?array $cache = null;

    /** @return array<string,mixed> */
    public static function all(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $self = new self();
        // Order matches mock.ts top-to-bottom so the shared PRNG stream lines up.
        $leads = $self->buildLeads();
        $proposals = $self->buildProposals($leads);
        $projects = $self->buildProjects($proposals);
        $systems = $self->buildSystems($projects);
        $clients = $self->buildClients($leads);

        return self::$cache = [
            'leads' => $leads,
            'proposals' => $proposals,
            'projects' => $projects,
            'systems' => $systems,
            'clients' => $clients,
            'equipment' => self::equipment(),
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function leads(): array
    {
        return self::all()['leads'];
    }

    /** @return list<array<string,mixed>> */
    public static function proposals(): array
    {
        return self::all()['proposals'];
    }

    /** @return list<array<string,mixed>> */
    public static function projects(): array
    {
        return self::all()['projects'];
    }

    /** @return list<array<string,mixed>> */
    public static function systems(): array
    {
        return self::all()['systems'];
    }

    /** @return list<array<string,mixed>> */
    public static function clients(): array
    {
        return self::all()['clients'];
    }
}

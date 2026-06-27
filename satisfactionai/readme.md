# Satisfaction AI — Dashboard

## Architecture technique

```
GLPI (PHP plugin) → fetch() navigateur → FastAPI (localhost:8000) → PostgreSQL
```

- Plugin PHP pur, pas de dépendance JS lourde (ni Bootstrap, jQuery, Vue/React)
- Chartist.js pour les graphiques, Font Awesome 6 pour les icônes
- CSS custom (pas de framework)

## Structure des fichiers

```
front/
  index.php                     ← Layout principal + filtres globaux + JS partagé
  critical.php                  ← Liste complète des tickets critiques
  components/
    overview.php                ← KPIs (4 cartes) + saiLoadOverview(qs)
    charts.php                  ← Trend line + donut + risque + saiLoadCharts(qs)
    insights.php                ← Catégories + Recommandations + saiLoadInsights(qs)
    alerts.php                  ← Alertes critiques + saiLoadAlerts()
    entity-table.php            ← Table satisfaction client + filtres inline + pagination
```

Chaque composant est indépendant : son HTML et sa fonction JS de chargement vivent dans le même fichier.

## Chargement indépendant

| Action | Recharge |
|--------|----------|
| Changer un filtre global (entité, période, etc.) | `saiLoadDashboard()` → overview + charts + insights + alerts |
| Cliquer "Filtrer" dans la section entité | `saiLoadEntityTable()` uniquement |
| Paginer la table entité | `saiLoadEntityTable()` uniquement |
| Chargement initial de la page | `saiLoadDashboard()` + `saiLoadEntityTable()` en parallèle |

**La table "Satisfaction par Client" n'est jamais impactée par les filtres globaux.**

## KPIs (4 cartes en haut)

| Carte | Source | Signification |
|-------|--------|---------------|
| **Score moyen** /10 | `note_sentiment` (enquête → NLP → 3.0 par défaut) × 2 | Note moyenne de sentiment, de 0 (très négatif) à 10 (très positif). Chaîne de fallback : si pas d'enquête → score NLP → 3.0 |
| **Volume analysé** | Tickets avec au moins un texte (contenu, solution ou suivi) scoré par NLP | Nombre total de tickets analysés par le modèle `distilcamembert-base-sentiment` |
| **Alertes critiques** | `gold_alert.critical_tickets` | Tickets ouverts (statut = 2), aucune action (0 solution, 0 suivi, 0 tâche), âge ≥ TTR - 24h |
| **Taux de satisfaction** | `CSAT = note_sentiment` moyenne × 20 | Pourcentage de satisfaction (0–100%). Ex: note moyenne 2.98 → 59.6% |

## Filtres globaux (barre en haut)

| Filtre | Comportement |
|--------|-------------|
| **Période** | Jours remontant depuis aujourd'hui. Affecte KPIs, graphiques et tendance |
| **Entité** | Filtre les données par entité |
| **Catégorie** | Filtre les données par catégorie de ticket |
| **Priorité** | Filtre les tickets par niveau de priorité |

## Section Graphiques (3 colonnes)

### Évolution du sentiment (line chart)
- **Ligne bleue avec aire** : `avg_note_sentiment` par jour — le score de sentiment moyen
- **Points orange** : `avg_satisfaction` par jour — uniquement les jours avec réponses enquête
- **Échelle** : 1 (bas) à 5 (haut)
- **Fallback** : si pas assez de données, affiche un point unique à 0

### Répartition des sentiments (donut)
- **Vert (lime)** : positif (sentiment ≥ 3.0)
- **Gris** : neutre (2.0 ≤ sentiment < 3.0)
- **Orange** : négatif (sentiment < 2.0)

### Niveaux de risque (barres)
- **Critique**, **Élevé**, **Moyen**, **Faible**

## Section Alertes & Recommandations

| Carte | Action au clic |
|-------|---------------|
| **X tickets critiques** (rouge) | Ouvre `critical.php` avec les filtres actuels |
| **NPS : X** (orange) | Scrolle vers le tableau Satisfaction par Client |
| **Score moyen /10** (vert) | Scrolle vers les KPIs |

## Section Alertes Critiques

- Tableau des 5 tickets critiques les plus récents
- Lignes cliquables → détail (client, priorité, SLA TTR, âge, temps restant, date création)
- Endpoint : `GET /api/v1/alerts/critical-tickets?limit=5`

## Section Satisfaction par Client

- Paginé côté serveur (10 clients par page)
- Colonnes : Client, Tickets, Satisfaction (/5), Conformité SLA (%)
- Bouton Détail → modal custom avec stats complètes
- Endpoint : `GET /api/v1/stats/by-entity-satisfaction?limit=10&offset=0&name=&tickets_min=&sat_min=&sla_min=0&sla_max=100`

### Filtres inline (serveur)

| Filtre | Type | Envoyé à l'API |
|--------|------|----------------|
| **Rechercher un client** | Texte | `name=` |
| **Tickets min–max** | Nombre | `tickets_min=`, `tickets_max=` |
| **Satisfaction min–max** | Nombre | `sat_min=`, `sat_max=` |
| **SLA** | Dual range slider | `sla_min=`, `sla_max=` |

## JS partagé (dans index.php)

| Fonction | Rôle |
|----------|------|
| `saiQ(sel)` | `document.querySelector` raccourci |
| `saiGetval(id)` | Valeur entière d'un champ |
| `saiBuildQS()` | Construit la query string des filtres globaux |
| `saiFetch(endpoint)` | Fetch avec headers X-Client-Id/Secret |

## Pages

- `front/index.php` : Dashboard principal (inclut les 5 composants)
- `front/critical.php` : Liste complète des tickets critiques (page autonome)

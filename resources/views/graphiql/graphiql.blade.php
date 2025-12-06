<!DOCTYPE html>
<html lang="en">
<head>
    <title>GraphiQL</title>
    <style>
        body {
            margin: 0;
            height: 100dvh;
        }

        #graphiql {
            height: 100dvh;
        }

    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/graphiql@3/graphiql.min.css" />
</head>

<body>

<div id="graphiql"></div>
<script src="https://cdn.jsdelivr.net/npm/react@18/umd/react.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/react-dom@18/umd/react-dom.production.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/graphiql@3/graphiql.min.js"></script>
<script>
    const root = ReactDOM.createRoot(document.getElementById('graphiql'));

        const fetcher = async (params) =>{
            console.log('Sending Graphql request to /api/graphql');

            const response = await fetch('/api/graphql', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept':'application/json',
                },
                body: JSON.stringify(params),
            });
            console.log('Response status:', response.status);
            if(!response.ok) {
                const errorText = await response.text();
                console.error('Error response:', errorText);
                throw new Error(`HTTP error! status ${response.status}, body: ${errorText}`)
            }

            const data = await response.json();
            console.log('GraphQL response:', data);
            return data;
        };

        root.render(React.createElement(GraphiQL, { fetcher }));
</script>

</body>
</html>

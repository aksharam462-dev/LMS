# dashboard.py
import dash
from dash import dcc, html, Input, Output, State
import dash_bootstrap_components as dbc
import pandas as pd
import plotly.express as px
import io
import base64
from dash import dash_table

# Initialize Dash application
app = dash.Dash(__name__, external_stylesheets=[dbc.themes.BOOTSTRAP])
app.config.suppress_callback_exceptions = True

# Global variables
df = pd.DataFrame()
graph_data = pd.DataFrame()
subject_options = []

# Navbar Layout
navbar = dbc.Navbar(
    dbc.Container([
        dbc.NavbarBrand("Evaluation Dashboard", className="ml-2", style={"fontSize": "24px", "fontWeight": "bold", "color": "white"}),
        dbc.Nav([
            dbc.DropdownMenu(
                children=[
                    html.Div([
                        html.Label("Min Pre Test Score", style={"margin": "10px 0"}),
                        dcc.Input(
                            id="pre-test-min",
                            type="number",
                            placeholder="Min Pre Test Score",
                            style={"margin": "5px", "width": "100%"}
                        ),
                        html.Label("Max Pre Test Score", style={"margin": "10px 0"}),
                        dcc.Input(
                            id="pre-test-max",
                            type="number",
                            placeholder="Max Pre Test Score",
                            style={"margin": "5px", "width": "100%"}
                        ),
                        html.Label("Min Post Test Score", style={"margin": "10px 0"}),
                        dcc.Input(
                            id="post-test-min",
                            type="number",
                            placeholder="Min Post Test Score",
                            style={"margin": "5px", "width": "100%"}
                        ),
                        html.Label("Max Post Test Score", style={"margin": "10px 0"}),
                        dcc.Input(
                            id="post-test-max",
                            type="number",
                            placeholder="Max Post Test Score",
                            style={"margin": "5px", "width": "100%"}
                        )
                    ], style={"padding": "15px", "maxWidth": "200px"})
                ],
                nav=True,
                in_navbar=True,
                label="Rules",
                align_end=True,
                style={"color": "white"}
            )
        ], navbar=True)
    ]),
    color="primary",
    dark=True
)

# Layout
app.layout = dbc.Container([
    navbar,
    dbc.Row([
        dbc.Col([
            dcc.Upload(
                id="upload-excel",
                children=html.Div([
                    'Drag and Drop or ',
                    html.A('Select a CSV File')
                ]),
                style={
                    'width': '100%', 'height': '60px', 'lineHeight': '60px',
                    'borderWidth': '1px', 'borderStyle': 'dashed',
                    'borderRadius': '5px', 'textAlign': 'center', 'margin': '10px'
                },
                multiple=False
            ),
            html.Button("Convert CSV", id="convert-to-csv", n_clicks=0, className="btn btn-primary"),
            html.Div(id="csv-download-link", style={'margin': '10px 0'})
        ], width={'size': 6, 'offset': 3})
    ]),
    dbc.Row([
        dbc.Col([
            dcc.Upload(
                id="upload-excel-file",
                children=html.Div([
                    'Drag and Drop or ',
                    html.A('Select an Excel File')
                ]),
                style={
                    'width': '100%', 'height': '60px', 'lineHeight': '60px',
                    'borderWidth': '1px', 'borderStyle': 'dashed',
                    'borderRadius': '5px', 'textAlign': 'center', 'margin': '10px'
                },
                multiple=False
            ),
            html.Button("Convert Excel to CSV", id="convert-excel-to-csv", n_clicks=0, className="btn btn-primary"),
            html.Div(id="excel-csv-download-link", style={'margin': '10px 0'})
        ], width={'size': 6, 'offset': 3})
    ]),
    dbc.Row([
        dbc.Col([
            html.Div(id="file-preview-message", style={'margin': '10px 0', 'color': 'green', 'textAlign': 'center'}),
            dash_table.DataTable(id="file-preview-table", page_size=5),
            dcc.Input(
                id="search-student",
                type="text",
                placeholder="Search Student...",
                style={"margin": "10px", "width": "100%"}
            ),
            dcc.Checklist(
                id="test-type",
                options=[
                    {"label": "Pre Test", "value": "Pre Test"},
                    {"label": "Post Test", "value": "Post Test"}
                ],
                value=["Pre Test", "Post Test"],
                inline=True,
                style={"margin": "10px", "width": "100%"}
            ),
            dcc.Dropdown(
                id="subject-filter",
                multi=True,
                placeholder="Filter by Subjects...",
                style={"margin": "10px", "width": "100%"}
            ),
            dcc.Graph(id="bar-plot", style={"height": "600px"})  # Increased height for bigger graph area
        ], width={'size': 8, 'offset': 2})  # Adjusted width and offset for better alignment
    ])
], fluid=True)


# CSV parser function
def parse_csv(contents, filename):
    content_type, content_string = contents.split(',')
    decoded = base64.b64decode(content_string)
    if "csv" in filename:
        df = pd.read_csv(io.BytesIO(decoded))
        return df
    return pd.DataFrame()


# Excel parser function
def parse_excel(contents, filename):
    content_type, content_string = contents.split(',')
    decoded = base64.b64decode(content_string)
    if "xls" in filename or "xlsx" in filename:
        df = pd.read_excel(io.BytesIO(decoded))
        return df
    return pd.DataFrame()


@app.callback(
    Output("csv-download-link", "children"),
    Input("convert-to-csv", "n_clicks"),
    State("upload-excel", "contents"),
    State("upload-excel", "filename")
)
def convert_csv(n_clicks, contents, filename):
    if n_clicks > 0 and contents:
        df = parse_csv(contents, filename)
        csv_data = df.to_csv(index=False)
        csv_link = html.A(
            "Download CSV",
            href=f"data:text/csv;base64,{base64.b64encode(csv_data.encode()).decode()}",
            download=f"{filename.split('.')[0]}.csv",
            style={'color': 'blue', 'fontWeight': 'bold'}
        )
        return csv_link
    return ""


@app.callback(
    Output("excel-csv-download-link", "children"),
    Input("convert-excel-to-csv", "n_clicks"),
    State("upload-excel-file", "contents"),
    State("upload-excel-file", "filename")
)
def convert_excel_to_csv(n_clicks, contents, filename):
    if n_clicks > 0 and contents:
        df = parse_excel(contents, filename)
        csv_data = df.to_csv(index=False)
        csv_link = html.A(
            "Download CSV",
            href=f"data:text/csv;base64,{base64.b64encode(csv_data.encode()).decode()}",
            download=f"{filename.split('.')[0]}.csv",
            style={'color': 'blue', 'fontWeight': 'bold'}
        )
        return csv_link
    return ""


@app.callback(
    [Output("file-preview-table", "data"),
     Output("file-preview-table", "columns"),
     Output("file-preview-message", "children")],
    [Input("upload-excel", "contents"),
     Input("upload-excel-file", "contents")],
    [State("upload-excel", "filename"),
     State("upload-excel-file", "filename")]
)
def update_file_preview(csv_contents, excel_contents, csv_filename, excel_filename):
    df = pd.DataFrame()
    if csv_contents:
        df = parse_csv(csv_contents, csv_filename)
    elif excel_contents:
        df = parse_excel(excel_contents, excel_filename)

    if not df.empty:
        columns = [{"name": col, "id": col} for col in df.columns]
        return df.to_dict("records"), columns, "File uploaded successfully!"
    return [], [], ""


@app.callback(
    Output("subject-filter", "options"),
    [Input("upload-excel", "contents"),
     Input("upload-excel-file", "contents")],
    [State("upload-excel", "filename"),
     State("upload-excel-file", "filename")]
)
def update_subject_options(csv_contents, excel_contents, csv_filename, excel_filename):
    global subject_options
    df = pd.DataFrame()
    if csv_contents:
        df = parse_csv(csv_contents, csv_filename)
    elif excel_contents:
        df = parse_excel(excel_contents, excel_filename)

    if not df.empty:
        subject_options = df["Subject"].unique().tolist()
        return [{"label": subject, "value": subject} for subject in subject_options]
    return []


@app.callback(
    Output("bar-plot", "figure"),
    Input("search-student", "value"),
    Input("pre-test-min", "value"),
    Input("pre-test-max", "value"),
    Input("post-test-min", "value"),
    Input("post-test-max", "value"),
    Input("test-type", "value"),
    Input("subject-filter", "value"),
    [State("upload-excel", "contents"),
     State("upload-excel-file", "contents")],
    [State("upload-excel", "filename"),
     State("upload-excel-file", "filename")]
)
def update_bar_graph(search_value, pre_min, pre_max, post_min, post_max, selected_tests, selected_subjects, csv_contents, excel_contents, csv_filename, excel_filename):
    global graph_data
    df = pd.DataFrame()
    if csv_contents:
        df = parse_csv(csv_contents, csv_filename)
    elif excel_contents:
        df = parse_excel(excel_contents, excel_filename)

    if not df.empty:
        # Apply search filtering
        graph_data = df if search_value is None else df[df["Name"].str.contains(search_value, case=False)]

        # Apply Pre Test range filtering
        if pre_min is not None:
            graph_data = graph_data[graph_data["Pre Test"] >= pre_min]
        if pre_max is not None:
            graph_data = graph_data[graph_data["Pre Test"] <= pre_max]

        # Apply Post Test range filtering
        if post_min is not None:
            graph_data = graph_data[graph_data["Post Test"] >= post_min]
        if post_max is not None:
            graph_data = graph_data[graph_data["Post Test"] <= post_max]

        # Apply subject filtering if any selected
        if selected_subjects:
            graph_data = graph_data[graph_data["Subject"].isin(selected_subjects)]

        # Select columns based on test-type selection
        columns_to_include = ["Name", "Subject"] + selected_tests
        selected_df = graph_data[columns_to_include]

        # Melt the DataFrame for visualization
        melted_df = pd.melt(selected_df, id_vars=["Name", "Subject"], var_name="Test", value_name="Marks")

        fig = px.bar(
            melted_df,
            x="Subject", y="Marks",
            color="Test",
            barmode="group",
            facet_col="Name",
            title="Pre Test vs Post Test Scores",
            labels={"Marks": "Marks Scored", "Subject": "Subjects"}
        )
        return fig
    return px.bar(title="No Data Available")


if __name__ == "__main__":
    app.run(debug=True)




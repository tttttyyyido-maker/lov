import os
from telegram import Update
from telegram.ext import ApplicationBuilder, CommandHandler, ContextTypes


async def start(update: Update, context: ContextTypes.DEFAULT_TYPE) -> None:
    if update.message:
        await update.message.reply_text("ok")


def main() -> None:
    token = os.getenv("9124801248:AAG0t1sTRJLZgN9g8uWsg5YpsvvwiRek7po")
    if not token:
        raise RuntimeError("BOT_TOKEN is not set in environment variables")

    app = ApplicationBuilder().token(token).build()
    app.add_handler(CommandHandler("start", start))
    app.run_polling()


if name == "main":
    main()
